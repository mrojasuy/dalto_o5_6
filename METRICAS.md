# Métricas de la implementación (Claude Opus 5.5, `claude-opus-5-5`)

Fecha: 2026-12-29

## Tiempo
| Inicio | Fin (medición) | Duración |
|---|---|---|
| 10:39:28 | 10:44:28 | **300 s (5 min 00 s)** |

## Tokens (suma de `usage` de las 11 respuestas del modelo en este turno, leída del transcript de la sesión)
| Tipo | Tokens |
|---|---|
| Entrada sin caché | 24 |
| Salida | 34.702 |
| Escritura en caché | 65.259 |
| Lectura de caché | 1.092.764 |
| **Total procesado** | **1.192.749** |

Contexto de la sesión al terminar: 116.944 / 400.000 tokens (29 %).

## Costo estimado (equivalente a la API, precios de Opus 5.5)
Tarifas: entrada $4/MTok, salida $20/MTok, lectura de caché $0,20/MTok, escritura de caché $8/MTok (TTL de 1 h, el que usa esta sesión; $5/MTok con TTL de 5 min).

| Concepto | Costo |
|---|---|
| Entrada | $0,0001 |
| Salida | $0,694 |
| Escritura en caché (1 h) | $0,522 |
| Lectura de caché | $0,219 |
| **Total** | **≈ $1,44 USD** (≈ $1,24 con escrituras de caché de 5 min) |

Notas:
- La cuenta es de plan Team, así que no se factura por token. El costo es lo que costaría con la API. Uso del plan después de la tarea: 4 % del límite de 5 h y 2 % del semanal.
- No incluye los mensajes posteriores a la medición (cálculo de costo y este archivo), unos pocos miles de tokens más.
