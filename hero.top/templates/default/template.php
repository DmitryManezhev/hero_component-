<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="maxwidth-theme">
<section id="glavniy_block" class="hero__block">
    <div class="container-fluid">
      <div class="row">
 <div class="col-lg-12 col-md-12">
                <div class="hero__image">
                    <img src="<?= !empty($arParams["IMAGE_SRC"]) ? htmlspecialchars($arParams["IMAGE_SRC"]) : $componentPath . '/images/400.png' ?>" 
                         alt="<?= isset($arParams["ALT_TEXT"]) ? htmlspecialchars($arParams["ALT_TEXT"]) : '' ?>" />
                </div>
            </div>
      </div>
          <div class="row hero__container hero__container--left">

            <div class="col-lg-12 col-md-12">
                <div class="hero_subttitle">
                    
                    <p> <?= isset($arParams["SUBTITLE"]) ? htmlspecialchars($arParams["SUBTITLE"]) : '' ?></p>
                    
                </div>
            </div>
        </div>

        <div class="row">
         <div class="col-lg-12 col-md-12">
	 <p class="hero__text-text-main"><?= isset($arParams["TEXT"]) ? htmlspecialchars($arParams["TEXT"]) : '' ?></p>
</div>
<div class="col-lg-12 col-md-12">
<div class="hero__btns center-buttons">
                        <? if (!empty($arParams["HREF_FIRST"])): ?>
                            <a href="<?= htmlspecialchars($arParams["HREF_FIRST"]) ?>" type="button" class="btn btn-default">
                                <?= isset($arParams["LINK_FIRST"]) ? htmlspecialchars($arParams["LINK_FIRST"]) : '' ?>
                            </a>
                        <? endif; ?>
                        
                        </div> </div>
                      </div>
    </div>

</section>
</div>