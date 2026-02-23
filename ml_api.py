from flask import Flask, request, jsonify
from flask_cors import CORS
import pandas as pd
from sklearn.feature_extraction.text import CountVectorizer
from sklearn.naive_bayes import MultinomialNB

app = Flask(__name__)
CORS(app) # Allows your PHP server to communicate with this Python server

# 1. Load the Dataset
print("Loading dataset and training the AI model...")
try:
    df = pd.read_csv('tasks_dataset.csv')
except FileNotFoundError:
    print("ERROR: Could not find 'tasks_dataset.csv'. Make sure it is in the same folder.")
    exit()

# 2. Train the Machine Learning Model (Naive Bayes)
# CountVectorizer turns the text words into numbers the math algorithm can understand
vectorizer = CountVectorizer()
X = vectorizer.fit_transform(df['task_text'])
y = df['priority']

model = MultinomialNB()
model.fit(X, y)
print("Model trained successfully!")

# 3. Create the Web API Bridge
@app.route('/predict', methods=['POST'])
def predict():
    data = request.json
    task_text = data.get('task_text', '')
    
    if not task_text:
        return jsonify({'error': 'No task text provided'}), 400
        
    # The AI makes a guess based on what it learned
    text_vectorized = vectorizer.transform([task_text])
    prediction = model.predict(text_vectorized)[0]
    
    return jsonify({
        'task': task_text,
        'predicted_priority': prediction
    })

if __name__ == '__main__':
    print("Starting TaskFlow ML API on http://localhost:5000")
    app.run(port=5000)