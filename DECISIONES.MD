# DECISIONES.md — Registro de Decisiones de Arquitectura (ADR)

**Proyecto:** EuskoMenu / LocalSaaS  
**Propósito:** Documento de decisiones técnico que define y justifica la evolución de la arquitectura, stack y funcionalidades del proyecto a lo largo del tiempo.

---

## 📋 Plantilla para Registrar Nuevas Decisiones

Cada vez que se tome una decisión técnica relevante (cambio de librería, patrón de diseño, estrategia de BD, etc.), se agregará un bloque con la siguiente estructura:

```markdown
### ADR-00X: [Título breve de la decisión]

- **Fecha:** [AAAA-MM-DD]
- **Estado:** [Aprobado / Propuesto / Reemplazado]
- **Contexto:** [¿Qué problema estamos resolviendo o qué necesidad surgió?]
- **Decisión:** [¿Qué opción elegimos y cuál es la solución concreta?]
- **Motivos y Beneficios:**
  - [Razón principal 1]
  - [Razón principal 2]
- **Consecuencias / Trade-offs:** [¿Qué precio pagamos o qué limitaciones asumimos con esto dentro del software?]

### ADR-001: Estrategia de Multi-tenancy por Discriminador (`tenant_id`)

- **Fecha:** 2026-08-09
- **Estado:** Aprobado
- **Contexto:** Necesitamos gestionar múltiples restaurantes y comercios locales dentro de una única plataforma SaaS evitando la mezcla de datos entre negocios.
- **Decisión:** Implementar un esquema de base de datos de Multi-tenancy por discriminador utilizando la columna `tenant_id` en una única base de datos relacional (PostgreSQL).
- **Motivos y Beneficios:**
  - Facilidad de mantenimiento y despliegue al manejar una sola base de datos y un único juego de migraciones.
  - Menor coste de infraestructura en etapas iniciales del SaaS frente a arquitecturas de base de datos por cliente (Database-per-tenant).
  - Consultas eficientes mediante el uso de índices compuestos (`tenant_id`, `created_at`).
- **Consecuencias / Trade-offs:** Requiere un aislamiento estricto en la capa de aplicación (ORMs/Modelos) para evitar fugas de información entre tenants (*data leaks*).

---

### ADR-002: Aislamiento Global de Datos mediante Trait y Global Scope en Eloquent

- **Fecha:** 2026-08-09
- **Estado:** Aprobado
- **Contexto:** Al usar una base de datos compartida, existe el riesgo de que un desarrollador olvide añadir `WHERE tenant_id = X` en los controladores, exponiendo datos de un local a otro.
- **Decisión:** Crear un Trait reutilizable `BelongsToTenant` que inyecta automáticamente un Global Scope en Eloquent y asigna el `tenant_id` al crear nuevos registros.
- **Motivos y Beneficios:**
  - Seguridad por defecto: Todas las consultas a modelos protegidos filtran automáticamente los datos según el contexto del usuario autenticado.
  - Código más limpio en controladores y repositorios al no requerir cláusulas `.where('tenant_id', ...)` explícitas.
- **Consecuencias / Trade-offs:** Para consultas administrativas globales (SuperAdmin) será necesario eludir explícitamente el scope con `withoutGlobalScope()`.

---

### ADR-003: Estandarización del Idioma Inglés para el Código Fuente y Base de Datos

- **Fecha:** 2026-08-09
- **Estado:** Aprobado
- **Contexto:** El proyecto tiene un ámbito local (Euskadi), pero el código debe cumplir con estándares de desarrollo profesionales e internacionales.
- **Decisión:** Utilizar inglés exclusivamente para el nombrado de tablas, clases, métodos, variables, archivos del repositorio y comentarios de código. El idioma español o euskera se reservará únicamente para la interfaz de usuario (i18n/traducciones frontend).
- **Motivos y Beneficios:**
  - Mantiene la coherencia técnica con el ecosistema de Laravel, React y librerías de terceros (todas escritas en inglés).
  - Mejora la calidad técnica del portfolio de cara a procesos de selección internacionales.
  - Evita espanglish en nombres de variables o entidades (ej. `getPlatosByTenant`).
- **Consecuencias / Trade-offs:** Ninguna relevante a nivel técnico.
