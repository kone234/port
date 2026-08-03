<?php include("../../inc/top_detail.php") ?>
<?php include("../../inc/header_detail.php") ?>
<!-- HERO -->
<section class="detailHero">
  <div class="detailHeroImg"><img src="img/01_hero.jpg"></div>
  <div class="detailHeroOverlay"></div>
  <div class="detailHeroContent">
    <div class="metaValue"><span class="metaTag">UX/UI</span><span class="metaTag">Publishing</span></div>
    <h1 class="detailTitle"><span class="lineWrap"><i>BCHECK</i></span></h1>
    <p class="detailSub">WETREE · 2022</p>
    <button class="detailBtn" onClick="window.open('https://bcheck.kr')">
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
      <p>BCHECK는 환자의 치아 보험 정보를 기반으로 최적의 치료 플랜을 설계해주는 웹 플랫폼입니다.<br>보험 증권을 등록하면 보장 범위·면책 기간·보장 한도를 자동으로 분석해 임플란트·보철·충전 등 치료 항목별 실비 지원 가능 여부를 한눈에 확인할 수 있습니다.<br>치과 원장과 환자 모두를 사용자로 고려해, 복잡한 보험 정보를 직관적인 UI로 풀어내는 것이 핵심 과제였습니다.<br><br>라이트 블루 계열의 컬러 시스템과 정제된 테이블·카드 UI로 의료 데이터의 신뢰감과 가독성을 동시에 확보했습니다.</p>
    </div>
    <div class="overviewMeta reveal">
      <div class="metaItem"><div class="metaLabel">기간</div><div class="metaValue">2022.07 – 2022.08 (2개월)</div></div>
      <div class="metaItem"><div class="metaLabel">담당업무</div><div class="metaValue">UX/UI Design, Publishing</div></div>
      <div class="metaItem"><div class="metaLabel">기여도</div><div class="metaValue">100% (UX/UI 디자인)</div></div>
      <div class="metaItem"><div class="metaLabel">툴</div><div class="metaValue"><span class="metaTag">Figma</span><span class="metaTag">HTML/CSS</span><span class="metaTag">JavaScript(jQuery)</span></div></div>
    </div>
  </div>
</section>
<section class="detailArea">
  <!-- 핵심 설계 방향 -->
  <section class="capBlock">
    <div class="inner">
      <div class="secHead reveal">
        <div class="secNum">Point</div>
        <div class="secTitle">핵심 설계 방향</div>
      </div>
      <div class="pointCards">
        <div class="pointCard reveal">
          <div class="pointCardNum">01</div>
          <div class="pointCardTitle">복잡한 보험 정보의 시각화</div>
          <p class="pointCardDesc">보험사·상품명·보장 내용·면책 기간·감액 기간·보장 한도를 카드와 테이블 구조로 정리해 한눈에 파악할 수 있도록 설계했습니다. 정보의 양이 많아도 위계가 명확하게 느껴지도록 레이아웃을 구성했습니다.</p>
        </div>
        <div class="pointCard reveal">
          <div class="pointCardNum">02</div>
          <div class="pointCardTitle">치과 · 환자 양방향 UX</div>
          <p class="pointCardDesc">제휴 치과에서 환자의 보험 정보를 조회·매칭하는 흐름과, 환자가 직접 보험 증권을 등록·확인하는 흐름을 각각 설계했습니다. 역할에 따라 접근 경로를 분리해 불필요한 탐색을 줄였습니다.</p>
        </div>
        <div class="pointCard reveal">
          <div class="pointCardNum">03</div>
          <div class="pointCardTitle">신뢰감 있는 의료 플랫폼 디자인</div>
          <p class="pointCardDesc">라이트 블루 배경과 네이비·옐로우 포인트 컬러로 의료 서비스 특유의 신뢰감을 유지하면서, 카카오 로그인 등 친숙한 진입 방식으로 서비스 접근 허들을 낮췄습니다.</p>
        </div>
      </div>
    </div>
  </section>
  <!-- 메인 -->
  <section class="capBlock">
    <div class="inner">
      <div class="secHead reveal">
        <div class="secNum">01 Main</div>
        <div class="secTitle">내 보험으로 치료 범위를<br>바로 확인하는 메인 화면</div>
        <p class="secDesc">보험 정보를 입력하면 치아 보험의 보장 범위를 즉시 안내하는 서비스 특성을 메인 카피와 함께 직관적으로 전달했습니다.<br>아이소메트릭 스타일의 치아·임플란트 일러스트를 메인 비주얼로 활용해 서비스 성격을 한눈에 인지할 수 있도록 구성했으며, 카카오계정 연동으로 간편하게 시작할 수 있는 진입 구조를 설계했습니다.</p>
      </div>
      <div class="capImgWrap reveal">
        <div class="capImg"><img src="img/02_main.jpg"></div>
        <p class="capImgLabel">BCHECK 메인 화면 : 서비스 소개 · 로그인 진입</p>
      </div>
    </div>
  </section>
  <!-- 마이페이지 · 고객 관리 -->
  <section class="capBlock">
    <div class="inner">
      <div class="layoutSplit">
        <div class="splitText reveal">
          <div class="secNum">02 고객 보험 정보</div>
          <div class="secTitle">보험 증권부터 보장 내역까지<br>한 화면에서 관리</div>
          <p class="secDesc">마이페이지 내 고객 관리 화면으로, 등록된 보험 증권 목록과 보험사별 세부 보장 내용을 카드 형태로 정리했습니다. 보험 약관 조회·증권 사진·보험 리포트를 아이콘 버튼으로 빠르게 접근할 수 있도록 구성했습니다.<br><br>내보험다보여·BCHECK 분류 배지로 데이터 출처를 구분하고, 수정·보험정보 매칭 등 액션 버튼을 카드 하단에 배치해 업무 흐름을 끊김 없이 이어갈 수 있도록 설계했습니다.</p>
        </div>
        <div class="capImgWrap reveal">
          <div class="capImg"><img src="img/03_page1.jpg"></div>
          <p class="capImgLabel">마이페이지 : 고객 보험 정보 · 보장 내역 카드</p>
        </div>
      </div>
    </div>
  </section>
  <!-- 보험 리포트 모달 -->
  <section class="capBlock">
    <div class="inner">
      <div class="layoutSplit reverse">
        <div class="splitText reveal">
          <div class="secNum">03 보험 리포트</div>
          <div class="secTitle">담보·면책·감액·보장 한도를<br>한눈에 보여주는 리포트</div>
          <p class="secDesc">보험 리포트 모달에서는 담보명·면책 기간·감액 기간·보장 한도를 테이블로 구조화해 치료 항목별 실비 지원 가능 여부를 즉시 파악할 수 있도록 했습니다.<br>충전치료·크라운·재식립 임플란트 등 항목별 조건을 명확하게 분리해 표시하고, 오버레이 모달 구조로 페이지 이탈 없이 상세 정보를 확인할 수 있게 설계했습니다.</p>
        </div>
        <div class="capImgWrap reveal">
          <div class="capImg"><img src="img/03_page2.jpg"></div>
          <p class="capImgLabel">보험 리포트 모달 : 담보별 면책·감액·보장 한도 테이블</p>
        </div>
      </div>
    </div>
  </section>
</section>
<?php include("../../inc/footer.php") ?>