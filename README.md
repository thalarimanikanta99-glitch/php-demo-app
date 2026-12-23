
# PHP Demo Application

A PHP application for DevOps CI/CD practice.

## Technologies
- PHP
- Docker
- Jenkins
- Trivy
- Docker Hub
- Kubernetes
- Argo CD

## Application Port
80

## Docker Build
docker build -t php-demo-app:v1 .

## Docker Run
docker run -d -p 8080:80 php-demo-app:v1
