import os

# Define the root directory
root_dir = r"c:\Apache24\htdocs\sls"

# Replacements mapping
replacements = {
    "SalesPulse": "isoftro",
    "iSoftware": "isoftro",
    "admin@isoftware.com": "admin@isoftro.com",
    "marcus@isoftware.com": "marcus@isoftro.com",
    "elena@isoftware.com": "elena@isoftro.com",
    "david@isoftware.com": "david@isoftro.com"
}

def replace_in_file(file_path):
    try:
        with open(file_path, 'r', encoding='utf-8') as f:
            content = f.read()
        
        original_content = content
        for old, new in replacements.items():
            content = content.replace(old, new)
        
        if content != original_content:
            with open(file_path, 'w', encoding='utf-8') as f:
                f.write(content)
            print(f"Updated: {file_path}")
    except Exception as e:
        print(f"Skipping {file_path}: {e}")

# Walk through the directory
for subdir, dirs, files in os.walk(root_dir):
    # Skip the 'desing' directory to avoid messing with original prototypes if not needed
    if 'desing' in subdir:
        continue
    if '.git' in subdir:
        continue
    
    for file in files:
        if file.endswith(('.php', '.css', '.md', '.sql', '.html')):
            file_path = os.path.join(subdir, file)
            replace_in_file(file_path)

print("Branding replacement complete.")
