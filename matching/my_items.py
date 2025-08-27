import sys
import json
import torch
from PIL import Image
from transformers import CLIPProcessor, CLIPModel
from sklearn.metrics.pairwise import cosine_similarity

# Load model
model = CLIPModel.from_pretrained("openai/clip-vit-base-patch32")
processor = CLIPProcessor.from_pretrained("openai/clip-vit-base-patch32")

def get_image_embedding(path):
    image = Image.open(path).convert("RGB")
    inputs = processor(images=image, return_tensors="pt")
    with torch.no_grad():
        return model.get_image_features(**inputs).numpy()

def get_text_embedding(text):
    inputs = processor(text=[text], return_tensors="pt", padding=True)
    with torch.no_grad():
        return model.get_text_features(**inputs).numpy()

# Read JSON from stdin
data = json.loads(sys.stdin.read())
item = data["item"]
candidates = data["candidates"]

# Get embedding for the item
item_emb = get_text_embedding(item["desc"]) if item["type"] == "lost" else get_image_embedding(item["image"])

# Score each candidate by text description
results = []
for cand in candidates:
    cand_emb = get_text_embedding(cand["desc"])
    score = cosine_similarity(item_emb, cand_emb)[0][0]
    results.append({
        "id": cand["id"],
        "desc": cand["desc"],
        "score": float(score)
    })

# Return top 3 matches
results.sort(key=lambda x: x["score"], reverse=True)
print(json.dumps(results[:3]))
