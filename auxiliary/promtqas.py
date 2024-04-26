import openai

openai.api_key = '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'
def generate_diagnosis_prompt(image_path, patient_info):
    """
    Generate a prompt for the AI Assistant to analyze skin cancer likelihood based on an image and patient information.

    Parameters:
    - image_path (str): Path to the skin image.
    - patient_info (str): Relevant information about the patient.

    Returns:
    - str: The generated prompt.
    """
    prompt = f"You are a skin cancer detection assistant. Given the image at {image_path} and the following patient information:\n\n{patient_info}\n\nProvide a detailed analysis for the likelihood of melanoma and recommend further diagnostic steps."
    return prompt

def get_diagnosis_result(prompt, temperature=0.5, max_tokens=150):
    """
    Get the AI Assistant's diagnosis result based on the provided prompt.

    Parameters:
    - prompt (str): The prompt for the AI Assistant.
    - temperature (float): Controls the randomness of the output (default is 0.5).
    - max_tokens (int): Maximum number of tokens in the response (default is 150).

    Returns:
    - str: The AI Assistant's diagnosis result.
    """
    response = openai.Completion.create(
        engine="text-davinci-003",  # Choose the appropriate engine
        prompt=prompt,
        temperature=temperature,
        max_tokens=max_tokens
    )
    return response.choices[0].text.strip()

# Example usage:
image_path = "path/to/skin_image.jpg"
patient_info = "Patient: John Doe, Age: 45, Family history: None, Previous skin conditions: None"

# Generate prompt
diagnosis_prompt = generate_diagnosis_prompt(image_path, patient_info)

# Get diagnosis result
result = get_diagnosis_result(diagnosis_prompt)

print(result)
