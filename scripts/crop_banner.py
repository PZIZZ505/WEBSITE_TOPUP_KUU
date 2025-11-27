#!/usr/bin/env python3
"""
Crop a banner image by percentage or pixel coordinates using Pillow.

Usage examples (PowerShell):
  python scripts\crop_banner.py "public\uploads\GAMBAR HOME1.jpg" --out "public\uploads\GAMBAR_HOME1_cropped.jpg" --left-pct 0.00 --top-pct 0.55 --right-pct 0.45 --bottom-pct 0.95

  # or using pixel coordinates
  python scripts\crop_banner.py "public\uploads\GAMBAR HOME1.jpg" --out "public\uploads\GAMBAR_home_crop2.jpg" --left 0 --top 700 --right 900 --bottom 1200

The script prints the original image size to help pick crop values.
Requires: Pillow (install with `pip install pillow`).
"""
import argparse
from PIL import Image
import os


def parse_args():
    p = argparse.ArgumentParser(description="Crop banner images by pct or pixels")
    p.add_argument('input', help='Input image path')
    p.add_argument('--out', '-o', help='Output image path (defaults to input_cropped.ext)')

    group = p.add_mutually_exclusive_group()
    group.add_argument('--left-pct', type=float, help='Left as fraction of width (0..1)')
    group.add_argument('--left', type=int, help='Left pixel coordinate')
    p.add_argument('--top-pct', type=float, help='Top as fraction of height (0..1)')
    p.add_argument('--top', type=int, help='Top pixel coordinate')
    p.add_argument('--right-pct', type=float, help='Right as fraction of width (0..1)')
    p.add_argument('--right', type=int, help='Right pixel coordinate')
    p.add_argument('--bottom-pct', type=float, help='Bottom as fraction of height (0..1)')
    p.add_argument('--bottom', type=int, help='Bottom pixel coordinate')

    p.add_argument('--show', action='store_true', help='Open the output image after saving')
    return p.parse_args()


def main():
    args = parse_args()
    inp = args.input
    if not os.path.isfile(inp):
        print(f"Input file not found: {inp}")
        return

    img = Image.open(inp)
    w, h = img.size
    print(f"Original image size: {w} x {h}")

    # Determine crop coordinates
    if args.left is not None or args.top is not None or args.right is not None or args.bottom is not None:
        left = args.left if args.left is not None else 0
        top = args.top if args.top is not None else 0
        right = args.right if args.right is not None else w
        bottom = args.bottom if args.bottom is not None else h
    else:
        # use percentages, default to full image
        left_pct = args.left_pct if args.left_pct is not None else 0.0
        top_pct = args.top_pct if args.top_pct is not None else 0.0
        right_pct = args.right_pct if args.right_pct is not None else 1.0
        bottom_pct = args.bottom_pct if args.bottom_pct is not None else 1.0
        left = int(round(left_pct * w))
        top = int(round(top_pct * h))
        right = int(round(right_pct * w))
        bottom = int(round(bottom_pct * h))

    # Clamp
    left = max(0, min(left, w - 1))
    top = max(0, min(top, h - 1))
    right = max(left + 1, min(right, w))
    bottom = max(top + 1, min(bottom, h))

    print(f"Crop box (pixels): left={left}, top={top}, right={right}, bottom={bottom}")

    cropped = img.crop((left, top, right, bottom))

    out_path = args.out
    if not out_path:
        base, ext = os.path.splitext(inp)
        out_path = f"{base}_cropped{ext}"

    cropped.save(out_path)
    print(f"Saved cropped image to: {out_path}")

    if args.show:
        try:
            cropped.show()
        except Exception as e:
            print(f"Could not open image viewer: {e}")


if __name__ == '__main__':
    main()
