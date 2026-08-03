<?php include("../../inc/top_detail.php") ?>
<?php include("../../inc/header_detail.php") ?>
<!-- HERO -->
<section class="detailHero">
  <div class="detailHeroImg"><img src="img/01_hero.jpg"></div>
  <div class="detailHeroOverlay"></div>
  <div class="detailHeroContent">
    <div class="metaValue"><span class="metaTag">UX/UI</span><span class="metaTag">Publishing</span></div>
    <h1 class="detailTitle">GH 챗봇</h1>
    <p class="detailSub">경기주택도시공사 · 2023</p>
    <button class="detailBtn" onClick="window.open('https://www.gh.or.kr/gh/index.do')">
      <i>사이트 바로가기</i>
      <svg class="linkIcon" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M7 17L17 7M17 7H8M17 7V16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </button>
  </div>
</section>
<section class="detailOverview">
  <div class="inner">
    <div class="overviewDesc reveal">
      <p>GH 전세임대챗봇은 경기주택도시공사의 전세임대 서비스를 보다 쉽고 친근하게 안내하기 위해 구축된 모바일 챗봇 서비스입니다.<br>일반·즉시 지원·자립준비청년 등 유형별 진입 구조를 명확히 분리하고, 대화형 흐름 안에서 사용자가 원하는 정보에 빠르게 도달할 수 있도록 UX를 설계했습니다.<br>공공 서비스 특성상 정보 전달의 정확성과 신뢰감이 중요한 만큼, GH의 블루 계열 브랜드 컬러를 일관되게 적용하면서도 딱딱하지 않은 친근한 인터페이스를 구현하는 데 집중했습니다.</p>
    </div>
    <div class="overviewMeta reveal">
      <div class="metaItem"><div class="metaLabel">기간</div><div class="metaValue">2023.07 (1개월)</div></div>
      <div class="metaItem"><div class="metaLabel">담당업무</div><div class="metaValue">UX/UI Design, Publishing</div></div>
      <div class="metaItem"><div class="metaLabel">기여도</div><div class="metaValue">100% (챗봇 UX/UI 디자인 및 퍼블리싱)</div></div>
      <div class="metaItem"><div class="metaLabel">툴</div><div class="metaValue"><span class="metaTag">Figma</span><span class="metaTag">HTML/CSS</span><span class="metaTag">JavaScript(jQuery)</span></div></div>
    </div>
  </div>
</section>
<section class="detailArea">
  <!-- 핵심 개선 포인트 -->
  <section class="capBlock">
    <div class="inner">
      <div class="secHead reveal">
        <div class="secNum">Point</div>
        <div class="secTitle">핵심 설계 방향</div>
      </div>
      <div class="pointCards">
        <div class="pointCard reveal">
          <div class="pointCardNum">01</div>
          <div class="pointCardTitle">유형별 진입 구조 설계</div>
          <p class="pointCardDesc">일반·즉시 지원·자립준비청년·자주 묻는 질문으로 유형을 분리해, 사용자가 첫 화면에서 바로 자신에게 맞는 흐름으로 진입할 수 있도록 구성했습니다.</p>
        </div>
        <div class="pointCard reveal">
          <div class="pointCardNum">02</div>
          <div class="pointCardTitle">친근한 대화형 UI</div>
          <p class="pointCardDesc">메신저 형태의 말풍선 인터페이스와 이모지를 적극 활용해 공공기관 서비스임에도 딱딱하지 않고 편안한 사용 경험을 제공했습니다.</p>
        </div>
        <div class="pointCard reveal">
          <div class="pointCardNum">03</div>
          <div class="pointCardTitle">브랜드 컬러 기반 시각 설계</div>
          <p class="pointCardDesc">GH의 블루 계열 컬러를 헤더·버튼·액센트에 일관 적용하고, 오렌지 포인트 컬러로 주요 액션 영역을 강조해 시각적 위계를 명확히 했습니다.</p>
        </div>
      </div>
    </div>
  </section>
  <!-- 메인 -->
  <section class="capBlock">
    <div class="inner">
      <div class="secHead reveal">
        <div class="secNum">01 Main</div>
        <div class="secTitle">첫 화면부터 명확한 유형 선택</div>
        <p class="secDesc">챗봇 진입 시 사용자 유형을 즉시 선택할 수 있는 홈 화면입니다.<br>일반·즉시 지원·자립준비청년·자주 묻는 질문(FAQ) 4가지 유형을 그리드 버튼으로 배치해 첫 선택에서 혼선 없이 원하는 흐름으로 이동할 수 있도록 했습니다.</p>
      </div>
      <div class="capImgWrap reveal">
        <div class="capImg"><img src="img/02_main.jpg"></div>
        <p class="capImgLabel">챗봇 메인 화면 : 유형 선택 진입 구조</p>
      </div>
    </div>
  </section>
  <!-- 대화 화면 -->
  <section class="capBlock">
    <div class="inner">
      <div class="layoutSplit">
        <div class="splitText reveal">
          <div class="secNum">02 Chat</div>
          <div class="secTitle">대화 흐름으로 안내하는<br>질문·답변 인터페이스</div>
          <p class="secDesc">사용자의 선택에 따라 챗봇이 단계적으로 정보를 안내하는 대화형 화면입니다. 말풍선 형태의 응답과 버튼형 선택지를 조합해 복잡한 전세임대 정보도 자연스러운 흐름으로 전달될 수 있도록 설계했습니다.<br><br>메신저 UX에 익숙한 사용자라면 별도의 학습 없이 바로 사용할 수 있도록, 친숙한 인터랙션 패턴을 기반으로 퍼블리싱했습니다.</p>
        </div>
        <div class="capImgWrap reveal">
          <div class="chatbotImg">
            <div class="iconImg"><img src="img/03_sub1_icon.png"></div>
            <div class="capImg mobileCapImg"><img src="img/03_sub1.jpg"></div>
          </div>
          <p class="capImgLabel">채팅 화면 : 대화형 질문 · 답변 흐름</p>
        </div>
      </div>
    </div>
  </section>
  <!-- 자주 묻는 질문 -->
  <section class="capBlock">
    <div class="inner">
      <div class="layoutSplit reverse">
        <div class="splitText reveal">
          <div class="secNum">03 FAQ</div>
          <div class="secTitle">자주 묻는 질문으로<br>빠른 정보 접근</div>
          <p class="secDesc">가장 많이 찾는 질문을 버튼 목록으로 제공해 탐색 없이 바로 원하는 답변에 접근할 수 있도록 구성했습니다.<br><br>하단 문의하기 영역에는 콜센터 번호와 운영시간을 함께 표시해 챗봇으로 해결되지 않는 경우에도 이탈 없이 지원을 이어갈 수 있도록 했습니다.</p>
        </div>
        <div class="capImgWrap reveal">
          <div class="capImg mobileCapImg"><img src="img/03_sub2.jpg"></div>
          <p class="capImgLabel">FAQ 화면 : 자주 묻는 질문 · 문의하기</p>
        </div>
      </div>
    </div>
  </section>
</section>
<?php include("../../inc/footer.php") ?>