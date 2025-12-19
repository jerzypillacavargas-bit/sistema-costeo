# 📡 Documentación de API REST

El sistema expone un microservicio JSON para permitir la integración con plataformas externas (E-commerce, Marketplaces) y consulta de catálogo en tiempo real.

## Endpoint: Catálogo de Productos

Recupera la lista completa de productos disponibles con sus precios estimados y stock.

* **URL:** `/sistema_costeo/public/api_productos.php`
* **Método:** `GET`
* **Autenticación:** Requiere Token Bearer en el Header.
    * `Authorization: Bearer {TU_TOKEN_SECRETO}`
* **Formato de Respuesta:** JSON (RFC 8259)

### Ejemplo de Respuesta Exitosa (200 OK)

```json
{
  "status": "success",
  "count": 12,
  "data": [
    {
      "sku": "M-01",
      "nombre": "Mesa de Noche Pino",
      "categoria": "Muebles",
      "precio_est": 150.00,
      "moneda": "PEN",
      "disponible": true
    },
    {
      "sku": "S-05",
      "nombre": "Silla Comedor",
      "categoria": "Muebles",
      "precio_est": 95.00,
      "moneda": "PEN",
      "disponible": true
    },
    {
      "sku": "E-12",
      "nombre": "Estante Modular",
      "categoria": "Almacenamiento",
      "precio_est": 280.00,
      "moneda": "PEN",
      "disponible": false
    }
  ],
  "timestamp": "2025-12-19T10:30:00Z"
}
