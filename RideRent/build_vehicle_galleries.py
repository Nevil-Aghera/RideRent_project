import os
import json
import urllib.request
import urllib.parse
import time
from PIL import Image

HEADERS = {'User-Agent': 'RideRentPlatform/2.0 (contact@riderent.com)'}

def get_image_url_from_title(title, width=1280):
    api_url = f"https://commons.wikimedia.org/w/api.php?action=query&titles={urllib.parse.quote(title)}&prop=imageinfo&iiprop=url&iiurlwidth={width}&format=json"
    req = urllib.request.Request(api_url, headers=HEADERS)
    try:
        with urllib.request.urlopen(req, timeout=12) as response:
            data = json.loads(response.read().decode())
            pages = data['query']['pages']
            for page in pages.values():
                if 'imageinfo' in page and len(page['imageinfo']) > 0:
                    info = page['imageinfo'][0]
                    return info.get('thumburl') or info.get('url')
    except Exception as e:
        print(f"Error fetching url for {title}: {e}")
    return None

def download_image(url, dest_path):
    req = urllib.request.Request(url, headers=HEADERS)
    try:
        with urllib.request.urlopen(req, timeout=15) as response:
            data = response.read()
            with open(dest_path, 'wb') as f:
                f.write(data)
            return True
    except Exception as e:
        print(f"Error downloading {url}: {e}")
        return False

# Test for toyota-corolla and royal-enfield-classic-350
print("Script template ready")
