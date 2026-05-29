from flask import Flask, request, jsonify
import requests

app = Flask(__name__)

OLLAMA_URL = "http://127.0.0.1:11434/api/generate"


def limit_text(text, max_chars=950):
    text = (text or "").strip()

    if len(text) <= max_chars:
        return text

    trimmed = text[:max_chars].rsplit(" ", 1)[0].strip()

    if not trimmed:
        trimmed = text[:max_chars].strip()

    return trimmed


@app.route("/")
def home():
    return "Python AI Flask API is running"


@app.route("/enhance", methods=["POST"])
def enhance():
    data = request.get_json() or {}

    prompt = data.get("prompt", "").strip()

    if not prompt:
        return jsonify({
            "success": False,
            "result": "Prompt is required."
        }), 400

    try:
        response = requests.post(
            OLLAMA_URL,
            json={
                "model": "llama3.2",
                "prompt": f"""
Rewrite this project description as if a real client wrote it.

Rules:
- Sound natural and human
- Do NOT sound like ChatGPT or AI
- Do NOT create a formal proposal
- Do NOT add greetings
- Do NOT add sign-offs
- Do NOT add names
- Do NOT add placeholders
- Do NOT add fake budget values
- Keep it ready to paste directly into a freelancer marketplace request form
- Keep it practical and realistic
- Mention requirements clearly
- Use simple language
- Keep it under 950 characters
- Do not exceed 950 characters

Project:
{prompt}
""",
                "stream": False
            },
            timeout=120
        )

        result = response.json()

        return jsonify({
            "success": True,
            "result": limit_text(result.get("response", "No AI response generated."))
        })

    except Exception as error:
        return jsonify({
            "success": False,
            "result": str(error)
        }), 500


@app.route("/proposal", methods=["POST"])
def proposal():
    data = request.get_json() or {}

    prompt = data.get("prompt", "").strip()

    if not prompt:
        return jsonify({
            "success": False,
            "result": "Prompt is required."
        }), 400

    try:
        response = requests.post(
            OLLAMA_URL,
            json={
                "model": "llama3.2",
                "prompt": f"""
Write a natural freelancer proposal for this project.

Rules:
- Sound human and professional
- Do NOT sound robotic or overly formal
- Do NOT mention that AI wrote it
- Keep it friendly and confident
- Focus on how the freelancer can help
- Mention relevant skills naturally
- Keep it ready to paste into a proposal form
- Keep it under 950 characters
- Do not exceed 950 characters

Project or freelancer notes:
{prompt}
""",
                "stream": False
            },
            timeout=120
        )

        result = response.json()

        return jsonify({
            "success": True,
            "result": limit_text(result.get("response", "No AI response generated."))
        })

    except Exception as error:
        return jsonify({
            "success": False,
            "result": str(error)
        }), 500


if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5050, debug=True)