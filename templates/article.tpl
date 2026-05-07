{include file='layouts/header.tpl'}

<div class="row">
    <div class="col-lg-8">
        <article>
            <h1 class="mb-3">{$article.title}</h1>
            
            <div class="mb-3 text-muted">
                <span>📅 {$article.created_at|date_format:"%d.%m.%Y"}</span>
                <span class="ms-3">👁️ Просмотров: {$article.views}</span>
            </div>
            
            {if $article.image}
            <div class="mb-4">
                <img src="{$article.image}" class="img-fluid rounded" alt="{$article.title}">
            </div>
            {/if}
            
            <div class="mb-4">
                <strong>Категории:</strong>
                {foreach $categories as $cat}
                <a href="/category/{$cat.id}" class="badge bg-secondary text-decoration-none me-1">{$cat.name}</a>
                {/foreach}
            </div>
            
            <div class="lead mb-4">
                {$article.description}
            </div>
            
            <div class="content">
                {$article.content}
            </div>
        </article>
    </div>
    
    {if $similar}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Похожие статьи</h5>
            </div>
            <div class="card-body">
                {foreach $similar as $item}
                <div class="similar-card mb-3 pb-3 {if not $item@last}border-bottom{/if}">
                    <h6>
                        <a href="/article/{$item.id}" class="text-decoration-none">
                            {$item.title}
                        </a>
                    </h6>
                    <small class="text-muted">
                        {$item.created_at|date_format:"%d.%m.%Y"} | 👁️ {$item.views}
                    </small>
                </div>
                {/foreach}
            </div>
        </div>
    </div>
    {/if}
</div>

{include file='layouts/footer.tpl'}
