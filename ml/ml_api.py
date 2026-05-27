from flask import Flask, request, jsonify
import pandas as pd
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.naive_bayes import MultinomialNB
from sklearn.pipeline import make_pipeline
import os

app = Flask(__name__)

# ==========================================
# 1. TRAIN THE SMARTER AI ON STARTUP
# ==========================================
try:
    # Safe relative path resolution
    base_dir = os.path.dirname(__file__)
    dataset_path = os.path.join(base_dir, 'tasks_dataset.csv')
    
    # Load the new dataset
    df = pd.read_csv(dataset_path)
    
    # Combine Category + Task Text for maximum context
    df['combined_features'] = df['category'] + " " + df['task_text']
    
    # Create and train the model
    model = make_pipeline(TfidfVectorizer(), MultinomialNB())
    model.fit(df['combined_features'], df['priority'])
    
    print("✅ Smarter AI Model trained successfully with Categories!")
except Exception as e:
    print(f"❌ Error loading dataset: {e}")
    model = None

# ==========================================
# 2. HANDLE PREDICTION REQUESTS FROM PHP
# ==========================================
@app.route('/predict', methods=['POST'])
def predict():
    if not model:
        return jsonify({'error': 'Model not trained'}), 500
        
    data = request.get_json()
    task_text = data.get('task_text', '')
    category = data.get('category', 'Personal')
    
    # Combine the incoming data the exact same way we trained it
    combined_input = f"{category} {task_text}"
    
    # Predict the priority
    predicted_priority = model.predict([combined_input])[0]
    
    return jsonify({
        'predicted_priority': predicted_priority
    })

if __name__ == '__main__':
    app.run(debug=True, port=5000)
