# Boulaide WordPress Plugin

![WordPress](https://img.shields.io/badge/WordPress-5.0+-blue?logo=wordpress)
![PHP](https://img.shields.io/badge/PHP-8.0+-blue?logo=php)
![License](https://img.shields.io/badge/License-MIT-green)

## Overview
This is a custom WordPress plugin developed for the **Visit Boulaide** website, a commune in Luxembourg. The plugin enhances the website with:

- Two custom Gutenberg blocks.  
- A custom post type (`maps`) with a dedicated single template.  
- Pure PHP, JavaScript, and CSS implementation—no additional frameworks required.  

## Features
- **Custom Gutenberg Blocks**:
  - `/highlight-box` — Highlight content or important announcements.  
  - `/map-slider` — Display interactive maps in a slider format.  
- **Custom Post Type**:
  - `maps` — A post type for managing map entries.  
  - Single template provided for `maps` posts.  
- **Seamless Integration**: Fully compatible with the existing WordPress theme and page builder setup.  


## Screenshots

### Highlight Box
Insert the Highlight Box block via `/highlight-box` to showcase important content.

![Highlight Box Screenshot](assets/screenshots/highlight-box.avif)

### Map Slider
Insert the Map Slider block via `/map-slider` to display interactive maps in a slider format.

![Map Slider Screenshot](assets/screenshots/slider.avif)

## Installation
1. Download or clone this repository.  
2. Extract the plugin folder into your WordPress installation under `wp-content/plugins/`.  
3. Activate the plugin from the WordPress admin panel.  
4. The blocks will appear in the Gutenberg editor, and the `maps` post type will be available in the admin menu.

## Usage
- **Highlight Box** → `/highlight-box`  
- **Map Slider** → `/map-slider`  
- **Maps Post Type** → Add/edit entries via the WordPress admin; the single template will automatically apply.  

## Contributing
Contributions are welcome! Please follow WordPress coding standards for **PHP**, **JavaScript**, and **CSS**.  

## License
This plugin is licensed under the **MIT License**.
