# sentiment.py
from textblob import TextBlob
import sys
import json

def analyze_sentiment(text):
    blob = TextBlob(text)
    polarity = blob.sentiment.polarity
    if polarity > 0:
        sentiment = "Positive"
    elif polarity < 0:
        sentiment = "Negative"
    else:
        sentiment = "Neutral"
    result = {"sentiment": sentiment, "polarity": polarity}
    print(json.dumps(result))  # Output must be JSON

if __name__ == "__main__":
    if len(sys.argv) > 1:
        input_text = sys.argv[1]
        analyze_sentiment(input_text)
    else:
        print(json.dumps({"sentiment": "Neutral", "polarity": 0}))
