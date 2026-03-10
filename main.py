from google import genai 

#masukan api key didalam client
clients= genai.client(api_key="AIzaSyA4AK0muyvyzrbYIPhsBnNuk_dySvdkJ6k")

#pengolahan respon dari AI nya
masukan= input("mau tanya apa?")
response = clients.models.generate_contents(
    model = "gemini-2.0-flash",
    contents = masukan
)

print(response.text)