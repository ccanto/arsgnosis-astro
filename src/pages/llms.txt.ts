import type { APIContext } from 'astro';
import { getCollection } from 'astro:content';
import { SITE } from '../consts';

// llms.txt — directorio de contenido pensado para LLMs y motores de respuesta.
// Estándar emergente adoptado por Anthropic, OpenAI, Cloudflare y otros.
// https://llmstxt.org
export async function GET(_context: APIContext) {
  const posts = (await getCollection('blog', ({ data }) => !data.draft)).sort(
    (a, b) => b.data.pubDate.valueOf() - a.data.pubDate.valueOf()
  );

  const body = `# ${SITE.organization.name}

> ${SITE.description}

${SITE.author.bio}

## Sobre el autor

- **Nombre:** ${SITE.author.name}
- **Cargo:** ${SITE.author.jobTitle}
- **Organización:** ${SITE.organization.name}
- **Ubicación:** ${SITE.author.location}
- **Contacto:** ${SITE.author.email} · ${SITE.author.phone}

## Servicios

- Consultoría en adopción de Inteligencia Artificial para empresas.
- Capacitación ejecutiva en IA Generativa para directivos y equipos.
- Coaching estratégico para cúpulas directivas.
- Acompañamiento en proyectos de implementación de soluciones basadas en IA.

## Artículos del blog

${posts
  .map((post) => {
    const url = new URL(`/blog/${post.slug}`, SITE.url).toString();
    return `- [${post.data.hookPhrase ?? post.data.title}](${url}): ${post.data.description}`;
  })
  .join('\n')}

## Enlaces principales

- [Página principal](${SITE.url})
- [Blog completo](${SITE.url}/blog)
- [Sobre el autor](${SITE.url}/sobre-mi)
- [RSS](${SITE.url}/rss.xml)
- [Sitemap](${SITE.url}/sitemap-index.xml)
`;

  return new Response(body, {
    headers: {
      'Content-Type': 'text/plain; charset=utf-8',
      'Cache-Control': 'public, max-age=3600',
    },
  });
}
