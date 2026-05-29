# facturacion-web-aws

Sistema web de facturación desarrollado para una evaluación práctica de AWS.

## Tecnologías utilizadas

- AWS EC2
- AWS IAM
- Docker
- Docker Compose
- PHP
- MySQL
- phpMyAdmin
- GitHub
- Visual Studio Code

## Módulos del sistema

- Mod Login
- Mod Registro Usuarios
- Mod Registro Clientes
- Mod Razón Social
- Mod Registro Productos
- Mod Registro Categoría Producto
- Mod Facturación
- Mod Reportes de producto más vendido

## Servicios Docker

| Servicio | Puerto |
|---|---|
| Aplicación PHP | 8080 |
| phpMyAdmin | 8081 |
| MySQL | 3306 |

## Ejecutar el proyecto

```bash
docker compose up -d --build
