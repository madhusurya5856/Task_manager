from flask import Flask, request, jsonify
import pandas as pd
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.naive_bayes import MultinomialNB
from sklearn.pipeline import make_pipeline
import os

app = Flask(__name__)

# ==========================================
# 1. DYNAMIC MODEL LOADING & TRAINING
# ==========================================
model = None
last_mtime = 0

def get_trained_model():
    global model, last_mtime
    base_dir = os.path.dirname(__file__)
    dataset_path = os.path.join(base_dir, 'tasks_dataset.csv')
    
    try:
        if os.path.exists(dataset_path):
            current_mtime = os.path.getmtime(dataset_path)
            # Re-train only if model is not loaded or the file has been modified
            if model is None or current_mtime > last_mtime:
                # Load the dataset
                df = pd.read_csv(dataset_path)
                
                # Combine Category + Task Text for maximum context
                df['combined_features'] = df['category'] + " " + df['task_text']
                
                # Create and train the model
                new_model = make_pipeline(TfidfVectorizer(), MultinomialNB())
                new_model.fit(df['combined_features'], df['priority'])
                
                model = new_model
                last_mtime = current_mtime
                print(f"✅ AI Model trained/reloaded successfully! (mtime: {current_mtime})")
        else:
            print(f"⚠️ Dataset file not found at {dataset_path}")
    except Exception as e:
        print(f"❌ Error loading/training dataset: {e}")
        # Keep old model if available, otherwise remains None
        
    return model

# Train once on startup
get_trained_model()

# ==========================================
# 2. HANDLE PREDICTION REQUESTS FROM PHP
# ==========================================
@app.route('/predict', methods=['POST'])
def predict():
    # Dynamically check/reload the model if dataset changed
    current_model = get_trained_model()
    
    if not current_model:
        return jsonify({'error': 'Model not trained'}), 500
        
    data = request.get_json()
    task_text = data.get('task_text', '')
    category = data.get('category', 'Personal')
    
    # Combine the incoming data the exact same way we trained it
    combined_input = f"{category} {task_text}"
    
    # Predict the priority
    predicted_priority = current_model.predict([combined_input])[0]
    
    return jsonify({
        'predicted_priority': predicted_priority
    })

if __name__ == '__main__':
    app.run(debug=True, port=5000)

