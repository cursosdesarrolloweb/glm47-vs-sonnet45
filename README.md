# GLM 4.7 vs Claude Sonnet 4.5: Comparativa de Refactorización Laravel

Repositorio de comparativa entre **GLM 4.7** (plan Max) y **Claude Sonnet 4.5** refactorizando un controlador Laravel.

## El Experimento

Ambos modelos recibieron el mismo prompt:

> Refactoriza este controlador de pedidos aplicando buenas prácticas Laravel:
> - Código limpio y mantenible
> - Separación de responsabilidades
> - Patrones apropiados para la lógica de negocio
>
> No cambies la funcionalidad, solo mejora la arquitectura y calidad del código.

## Ramas

| Rama | Descripción |
|------|-------------|
| `master` | Código original (252 líneas, sin refactorizar) |
| `glm47` | Refactorización por GLM 4.7 Max |
| `sonnet45` | Refactorización por Claude Sonnet 4.5 |

## Resultados Rápidos

| Aspecto | GLM 4.7 Max | Claude Sonnet 4.5 |
|---------|-------------|-------------------|
| **Errores iniciales** | 0 | 4 |
| **Funcionó a la primera** | Si | No |
| **Líneas controlador** | 142 | 129 |
| **Patrón principal** | Service Layer | Actions |
| **Transacciones DB** | Si | No |
| **Modernizó el modelo** | No | Si |

## Conclusión

**GLM 4.7 Max** ganó en fiabilidad: código funcional sin iteraciones de corrección.

**Claude Sonnet 4.5** demostró mayor conocimiento técnico (patrones modernos, mejor estructura), pero falló en coherencia interna al implementar el cast automático del enum.

## Más Información

Lee el artículo completo de la comparativa en [GLM 4.7 vs Claude Sonnet 4.5: Refactorizando un Controlador Laravel](https://www.cursosdesarrolloweb.es/blog/glm-47-vs-claude-sonnet-45-refactorizando-un-controlador-laravel)

## Aprende a usar GLM 4.7 con Claude Code

[Usa Claude Code sin cuenta de Anthropic con GLM](https://www.cursosdesarrolloweb.es/course/usa-claude-code-sin-cuenta-de-anthropic-con-glm)
