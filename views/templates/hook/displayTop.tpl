{* CarouselBanner Template *}
{if !empty($slides)}
<div class="carouselbanner-wrapper" id="carouselbanner-{$module_id}">
    <div class="carouselbanner-slides">
        {foreach from=$slides item=slide}
        <div class="carouselbanner-slide">
            <img src="{$slide.image_url}" alt="{$slide.image_alt}" class="carouselbanner-image"/>
            <div class="carouselbanner-content">
                {if $slide.title}
                    <h2 class="carouselbanner-title">{$slide.title}</h2>
                {/if}
                {if $slide.description}
                    <p class="carouselbanner-description">{$slide.description}</p>
                {/if}
                {if $slide.cta_text && $slide.cta_link}
                    <a href="{$slide.cta_link}" class="carouselbanner-cta">{$slide.cta_text}</a>
                {/if}
            </div>
        </div>
        {/foreach}
    </div>
    <div class="carouselbanner-controls">
        <button class="prev-slide">&lt;</button>
        <button class="next-slide">&gt;</button>
    </div>
</div>
{/if}