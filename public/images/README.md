# Login Images

## Required Images

Place your login background images in this folder:

1. **`login 1.jpg`** - Main background image for login page
   - This image will be used as full-screen background
   - Recommended size: 1920x1080 or larger
   - Format: JPG, PNG

2. **`login 2.jpg`** - Reference image (optional)
   - Used as reference for create member form design
   - Not directly used in the application

## Image Path

The login page references the image as:
```html
background-image: url('/images/login 1.jpg');
```

## If Images Are Missing

If the images are not found, the login page will still work but the background will be empty. You can:
1. Add a fallback background color in CSS
2. Use a default placeholder image
3. Upload your vape shop images to this folder

## Upload Instructions

1. Copy your login images to this folder: `public/images/`
2. Name them exactly: `login 1.jpg` (with space and number)
3. Refresh the browser to see the changes

