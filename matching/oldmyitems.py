import sys
import json
import torch
from PIL import Image
from transformers import CLIPProcessor, CLIPModel
from sklearn.metrics.pairwise import cosine_similarity
from difflib import SequenceMatcher

# Load CLIP model
model = CLIPModel.from_pretrained("openai/clip-vit-base-patch32")
processor = CLIPProcessor.from_pretrained("openai/clip-vit-base-patch32")

# Read JSON from stdin
data = json.loads(sys.stdin.read())

desc1 = data.get("desc1", "")
desc2 = data.get("desc2", "")
img2_path = data.get("img2", "")
location1 = data.get("location1", "")
location2 = data.get("location2", "")

def get_text_embedding(text):
    inputs = processor(text=[text], return_tensors="pt", padding=True)
    with torch.no_grad():
        return model.get_text_features(**inputs).numpy()

def get_image_embedding(path):
    image = Image.open(path).convert("RGB")
    inputs = processor(images=image, return_tensors="pt")
    with torch.no_grad():
        return model.get_image_features(**inputs).numpy()

# Calculate desc ↔ desc similarity
desc_sim = 0.0
if desc1 and desc2:
    desc_emb1 = get_text_embedding(desc1)
    desc_emb2 = get_text_embedding(desc2)
    desc_sim = float(cosine_similarity(desc_emb1, desc_emb2)[0][0])

# Calculate desc ↔ image similarity
desc_img_sim = 0.0
if desc1 and img2_path:
    desc_emb1 = get_text_embedding(desc1)
    img_emb2 = get_image_embedding(img2_path)
    desc_img_sim = float(cosine_similarity(desc_emb1, img_emb2)[0][0])

# Calculate location similarity (simple string comparison)
loc_sim = 0.0
if location1 and location2:
    loc_sim = SequenceMatcher(None, location1.lower(), location2.lower()).ratio()

# Output results as JSON
print(json.dumps({
    "desc_to_desc": desc_sim,
    "desc_to_image": desc_img_sim,
    "location_similarity": loc_sim
}))
