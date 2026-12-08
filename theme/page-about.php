<?php get_header(); ?>

<main class="l-main  p-about__section">

  <nav class="c-breadcrumb" aria-label="現在地">
    <div class="l-inner">
      <ol class="c-breadcrumb__list">
        <?php bcn_display(); ?>
      </ol>
    </div>
  </nav>

  <header class="p-page-header">
    <div class="l-inner">
      <h1 class="c-section-title">
        <span class="c-section-title__en p-page-header__title">About</span>
        <span class="c-section-title__ja">私について</span>
      </h1>
      <p class="p-page-header__lead">
        奈良在住のコーダー。動画編集を入り口にWeb制作へ。いち当事者として「こうだったら面白い」「これがあれば助かる」と感じたことを、実際に形にしてきました。<br>しかし自分が当事者になれない&quot;相手&quot;については、これから挑戦していく領域です。当事者の声や基準を一つずつ学びながら、想像の精度を上げていきたいと思っています。学習の記録はXに毎日残しています。ゲーム・音楽・小説が好きです。
      </p>
    </div>
  </header>

  <section class="l-section" aria-labelledby="background-title">
    <div class="l-inner">
      <div class="p-about__head u-fade-up js-fade">
        <span class="p-about__num" aria-hidden="true">01</span>
        <h2 class="c-section-title">
          <span class="c-section-title__en">background</span>
          <span id="background-title" class="c-section-title__ja">背景</span>
        </h2>
        <p class="p-about__lead">
          前職の動画編集では、介護施設や保育園の紹介動画を6か月で29本納品しました。台本に指定のない場面でも、「見る人がこの施設で働きたいと思えるか」を基準に素材を取捨選択していました。当時、自分自身も仕事を探している立場でした。求職者として、硬いインタビューだけでなく、スタッフ同士の自然なやり取りや笑顔の場面があれば、働く場所の雰囲気がつかめて助かる——そう感じたから、自分の判断でカットを選んでいました。
          業務委託先の選考では、WordPressのテスト課題を3週間で納品して一回の挑戦で合格し、その後LPの実案件を受注・納品しました。(守秘義務のため非掲載)関連スクールから講師のオファーもいただきましたが、当時の自分の技術力では受講生のコードをその場で読み解いて直しきれないと判断し、辞退しています。できること・できないことを自分で見極めることが、現場で信頼を得る前提だと考えているためです。
        </p>
      </div>
    </div>
  </section>

  <section class="l-section" aria-labelledby="approach-title">
    <div class="l-inner">
      <div class="p-about__head u-fade-up js-fade">
        <span class="p-about__num" aria-hidden="true">02</span>
        <h2 class="c-section-title">
          <span class="c-section-title__en">Approach</span>
          <span id="approach-title" class="c-section-title__ja">コーダーとしての姿勢</span>
        </h2>
        <p class="p-about__lead">
          コーダーとして「何ができるか」と、その手前にある「どう向き合うか」。<br>技術の一覧と、AIや設計への姿勢を、ひと続きのものとしてまとめました。
        </p>
      </div>

      <div class="p-about__sub u-fade-up js-fade">
        <span class="p-about__sub-en">Capabilities</span>
        <h3 class="p-about__sub-title">対応可能な内容</h3>

        <div class="p-about__skills">
          <div class="p-about__skill">
            <span class="p-about__skill-en">Markup</span>
            <h4 class="p-about__skill-name">マークアップ・スタイリング</h4>
            <ul class="p-about__skill-list">
              <li class="p-about__skill-item">Figmaのデザインカンプを読み取り、PC・スマホでHTML/SCSS実装ができます</li>
              <li class="p-about__skill-item">セマンティックなHTMLの選択と、見出し階層の設計ができます</li>
              <li class="p-about__skill-item">FLOCSSによるCSS設計で、レイヤーの振り分けを判断しながら実装できます(今回が初めての本格導入)</li>
              <li class="p-about__skill-item">代替テキストやフォームのラベル関連付けは、基準を確認しながら実装しています</li>
              <li class="p-about__skill-item">WAI-ARIA・キーボード対応・コントラスト比は学習中です</li>
            </ul>
          </div>

          <div class="p-about__skill">
            <span class="p-about__skill-en">Interaction</span>
            <h4 class="p-about__skill-name">JavaScript・アニメーション</h4>
            <ul class="p-about__skill-list">
              <li class="p-about__skill-item">jQueryのコードを読み、意図を理解した上で修正できます</li>
              <li class="p-about__skill-item">GSAP・ScrollTriggerによるスクロール連動アニメーションを、このサイトのWorksで実装しました</li>
              <li class="p-about__skill-item">JavaScriptは学習中です</li>
            </ul>
          </div>

          <div class="p-about__skill">
            <span class="p-about__skill-en">CMS</span>
            <h4 class="p-about__skill-name">WordPress・CMS</h4>
            <ul class="p-about__skill-list">
              <li class="p-about__skill-item">静的サイトをPHPのオリジナルテーマへ移行し、このサイトとして公開しました</li>
              <li class="p-about__skill-item">ACFを活用した、更新しやすいサイト構築ができます</li>
              <li class="p-about__skill-item">Contact Form 7など主要プラグインの導入と設定ができます</li>
            </ul>
          </div>

          <div class="p-about__skill">
            <span class="p-about__skill-en">Tooling</span>
            <h4 class="p-about__skill-name">開発環境・ツール</h4>
            <ul class="p-about__skill-list">
              <li class="p-about__skill-item">手順に沿ってVite環境を構築し、開発からビルドまで進められます(エラー対応は学習中です)</li>
              <li class="p-about__skill-item">Gitによるバージョン管理とGitHubでのコード共有ができます(個人利用のみで、ブランチ運用やコンフリクト解消は未経験です)</li>
              <li class="p-about__skill-item">Figmaでのデザインカンプ確認と、必要に応じた簡易な調整ができます</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="p-about__sub u-fade-up js-fade" id="ai">
        <span class="p-about__sub-en">Working with AI</span>
        <h3 class="p-about__sub-title">AIとの向き合い方</h3>
        <p class="p-about__declare">
          AIは設計から実装まで全フェーズで能動的に使っています。ただし鵜呑みにはせず、最終的な判断は自分で持つこと、意図的にAIを使わず手を動かす時間を残すことを大事にしています。
        </p>

        <div class="p-about__ai">
          <div class="p-about__ai-block">
            <h4 class="p-about__ai-name">AIでのコード生成時の取り組み</h4>
            <ul class="p-about__ai-list">
              <li class="p-about__ai-item">生成されたコードの根拠を必ず質問する</li>
              <li class="p-about__ai-item">理解できないまま採用することはしない</li>
              <li class="p-about__ai-item">理解した内容を、意図ごとNotionに記録する</li>
            </ul>
          </div>

          <div class="p-about__ai-block">
            <h4 class="p-about__ai-name">AIとの対話で意識していること</h4>
            <ul class="p-about__ai-list">
              <li class="p-about__ai-item">抽象的な相談は避け、具体的な条件を示してから聞く</li>
              <li class="p-about__ai-item">AIの回答や提案を、自分で確かめてから受け入れる</li>
              <li class="p-about__ai-item">同意ではなく、率直な指摘を求める</li>
            </ul>
          </div>

          <div class="p-about__ai-block">
            <h4 class="p-about__ai-name">AIに任せないこと</h4>
            <ul class="p-about__ai-list">
              <li class="p-about__ai-item">何を採用するかの最終判断は、自分で行う</li>
              <li class="p-about__ai-item">相手起点のコピーライティングは自分で書く</li>
            </ul>
          </div>
        </div>
      </div>

    </div>
  </section>

  <section class="l-section p-about__section" aria-labelledby="site-title" id="about-this-site">
    <div class="l-inner">
      <div class="p-about__head u-fade-up js-fade">
        <span class="p-about__num" aria-hidden="true">03</span>
        <h2 class="c-section-title">
          <span class="c-section-title__en">About this site</span>
          <span id="site-title" class="c-section-title__ja">
            このサイトについて
          </span>
        </h2>
      </div>
      <dl class="p-about__meta u-fade-up js-fade">
        <div class="p-about__meta-row">
          <dt class="p-about__meta-term">concept</dt>
          <dd class="p-about__meta-desc">このサイトでは、伝えたいことを言葉で正直に届けることを軸にしました。<br>飾りで語るのではなく、テキストを主役に置き、デザインはそれを読みやすく支える役に徹しています。</dd>
        </div>
        <div class="p-about__meta-row">
          <dt class="p-about__meta-term">challenge </dt>
          <dd class="p-about__meta-desc">このサイトではデザインカンプがない状態から、コンセプトと掲載する内容を決め、ページ構成まで組み立てることに初めて取り組みました。技術面では、色と文字サイズを値と役割の2層に分けたデザイントークンと、wp-envとViteを組み合わせたWordPressの開発環境を初めて導入しました。構造化データ（JSON-LD）は、Googleのガイドラインを確認しながらページごとに必要性を判断する形で、初めて本格的に実装しています。</dd>
        </div>
        <div class="p-about__meta-row">
          <dt class="p-about__meta-term">design</dt>
          <dd class="p-about__meta-desc">主役はテキストなので、それを邪魔しないよう画面はできるだけシンプルにしました。<br>ただ、シンプルすぎると質素で頼りない印象にもなります。そこで、操作したときに&quot;活きる&quot;ような手応えを持たせ、アクセントのオレンジをアクションのスポットライトとして使い、ホバーの動きと余白で印象を支えています。</dd>
        </div>
        <div class="p-about__meta-row">
          <dt class="p-about__meta-term">stack</dt>
          <dd class="p-about__meta-desc">
            <ul class="p-about__stack">
              <li class="p-about__stack-tag">WordPress</li>
              <li class="p-about__stack-tag">PHP</li>
              <li class="p-about__stack-tag">SCSS</li>
              <li class="p-about__stack-tag">FLOCSS</li>
              <li class="p-about__stack-tag">JavaScript</li>
              <li class="p-about__stack-tag">GSAP</li>
              <li class="p-about__stack-tag">Vite</li>
              <li class="p-about__stack-tag">ACF</li>
            </ul>
          </dd>
        </div>
        <div class="p-about__meta-row">
          <dt class="p-about__meta-term">term</dt>
          <dd class="p-about__meta-desc">現在のバージョンは5月から作り始めて、約7ヶ月です。毎日ポートフォリオの自体の作業していたわけではないので、作業ログを数えると実働は約150日になります。最初は学習しながら作っていたので、前半はかなり時間がかかりました。</dd>
        </div>
      </dl>
      <div class="p-about__github">
        <a class="p-about__github-link c-button c-button--secondary" href="https://github.com/yuukicode133-code/portfolio" target="_blank" rel="noopener">
          GitHubを開く
          <span class="u-hidden-visually">(新しいタブで開く)</span>
        </a>
      </div>

      <div class="p-about__points">
        <div class="p-about__points-head u-fade-up js-fade">
          <span class="p-about__sub-en">Points</span>
          <h3 class="p-about__sub-title">工夫したポイント</h3>
        </div>

        <ol class="p-about__point-list">
          <?php get_template_part('template-parts/point'); ?>
        </ol>

        <div class="p-about__point-button">
          <a href="<?php echo esc_url(home_url('/works/')); ?>" class="c-arrow-link c-arrow-link--next">その他の実績を見る</a>
        </div>
      </div>

    </div>
  </section>

</main>

<?php get_footer(); ?>