from flask import Flask 
from flask_cors import CORS 
import os 
 
def create_app(): 
    app = Flask(__name__) 
    CORS(app) 
 
    app.config['SECRET_KEY'] = os.getenv('SECRET_KEY', 'dev-secret-key') 
    app.config['API_KEY'] = os.getenv('API_KEY', 'your-secret-flask-key-123') 
 
    from app.api.routes import api_bp 
    app.register_blueprint(api_bp, url_prefix='/api/v1') 
 
    return app 
