<?php include("../../inc/top_detail.php") ?>
<?php include("../../inc/header_detail.php") ?>
<!-- HERO -->
<section class="detailHero">
  <div class="detailHeroImg"><img src="img/01_hero.jpg"></div>
  <div class="detailHeroOverlay"></div>
  <div class="detailHeroContent">
    <div class="metaValue"><span class="metaTag">UX/UI Design</span><span class="metaTag">Publishing</span></div>
    <h1 class="detailTitle"><span class="lineWrap"><i>DENTALCLOUD</i></span></h1>
    <p class="detailSub">WETREE · 2023</p>
    <button class="detailBtn" onClick="window.open('https://dentalcloud.kr')">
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
      <p>덴탈클라우드는 치과와 기공소 간의 기공 의뢰 및 커뮤니케이션 과정을 디지털화하기 위해 구축된 플랫폼입니다.<br>AI OCR 기술을 기반으로 의뢰서를 자동 인식하여 입력 과정을 간소화하고, 기존의 비효율적인 업무 흐름을 개선하는 데 목적을 두었습니다.<br>본 프로젝트에서는 단순 기능 구현을 넘어, 실제 업무 환경에서의 사용성을 고려한 UI/UX 설계와 퍼블리싱 최적화에 집중했습니다.<br><br>대시보드는 주문 현황, 진행 상태, 일정 정보를 한눈에 파악할 수 있도록 정보 구조를 재정의하고, 카드형 요약 영역과 테이블 UI를 결합하여 가독성과 작업 효율을 동시에 확보했습니다.</p>
    </div>
    <div class="overviewMeta reveal">
      <div class="metaItem"><div class="metaLabel">기간</div><div class="metaValue">2023.03 – 2023.05 (3개월)</div></div>
      <div class="metaItem"><div class="metaLabel">담당업무</div><div class="metaValue">UX/UI Design, Publishing</div></div>
      <div class="metaItem"><div class="metaLabel">기여도</div><div class="metaValue">100% (UX/UI 디자인 및 퍼블리싱)</div></div>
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
          <div class="pointCardTitle">AI OCR 기반 자동 입력</div>
          <p class="pointCardDesc">기존 수기 의뢰서를 촬영·업로드하면 AI가 자동으로 내용을 인식·입력합니다. 반복 작업을 줄이고 입력 오류를 최소화했습니다.</p>
        </div>
        <div class="pointCard reveal">
          <div class="pointCardNum">02</div>
          <div class="pointCardTitle">메신저형 커뮤니케이션 UX</div>
          <p class="pointCardDesc">카카오톡·라인의 대화형 패턴을 참고해 치과-기공소 간 실시간 소통이 가능한 채팅 인터페이스를 설계했습니다.</p>
        </div>
        <div class="pointCard reveal">
          <div class="pointCardNum">03</div>
          <div class="pointCardTitle">상태 기반 컴포넌트 구조</div>
          <p class="pointCardDesc">주문 상태(의뢰서 접수 / 의뢰서 확인 / 출고완료 등)에 따라 스타일이 자동 전환되도록 설계해 유지보수성과 확장성을 확보했습니다.</p>
        </div>
      </div>
    </div>
  </section>
  <!-- 대시보드 -->
  <section class="capBlock">
    <div class="inner">
      <div class="secHead reveal">
        <div class="secNum">01 Dashboard</div>
        <div class="secTitle">업무 현황을 한눈에 파악하는 대시보드</div>
        <p class="secDesc">금일 주문 현황, 공지사항, 덴탈TALK, 주문 목록을 하나의 화면에서 확인할 수 있도록 구성했습니다. <br>카드형 요약 영역이 핵심 지표를 즉각적으로 인지하게 하고, 하단 테이블은 상태 배지 색상으로 진행 단계를 구분해 시각적 효율을 높였습니다.</p>
      </div>
      <div class="capImgWrap reveal">
        <div class="capImg mainCapImg fv1"><img src="img/02_main.jpg"></div>
        <p class="capImgLabel">메인 대시보드 : 주문 현황 · 공지사항 · 주문 관리 목록</p>
      </div>
    </div>
  </section>
  <!-- AI 기공의뢰서-->
  <section class="capBlock">
    <div class="inner">
      <div class="layoutSplit">
        <div class="splitText reveal">
          <div class="secNum">02 AI 기공의뢰서</div>
          <div class="secTitle">AI OCR로 자동 완성되는<br>기공의뢰서 상세</div>
          <p class="secDesc">의뢰서 기본 정보, 발송물품, 의뢰 내용이 구조화된 테이블로 정리됩니다. 우측 채팅 패널에서 치과-기공소 간 실시간 커뮤니케이션이 가능하며, 수정·확인 이력도 함께 기록됩니다.<br><br>메신저 UX에 익숙한 사용자라면 별도의 교육 없이 바로 사용할 수 있도록 인터페이스를 설계했습니다.</p>
        </div>
        <div class="capImgWrap reveal">
          <div class="capImg"><img src="img/03_sub1.jpg"></div>
          <p class="capImgLabel">AI 기공의뢰서 상세 : 의뢰 정보 + 채팅 패널</p>
        </div>
      </div>
    </div>
  </section>
  <!-- AI 기공주문-->
  <section class="capBlock">
    <div class="inner">
      <div class="secHead reveal">
        <div class="secNum">03 AI 기공주문</div>
        <div class="secTitle">단계별로 안내되는<br>기공 주문 플로우</div>
        <p class="secDesc">기공소 선택 → 기공의뢰서 작성의 2단계 플로우로 주문을 완성합니다. 각 단계가 명확하게 구분하며, 어렵지 않게 직관적으로 구성했습니다.</p>
      </div>
      <div class="layout2col" style="margin-bottom:1.4em;">
        <div class="capImgWrap reveal">
          <div class="capImg"><img src="img/03_sub2.jpg"></div>
          <p class="capImgLabel">STEP 1 : 기공소 선택 완료 상태</p>
        </div>
        <div class="capImgWrap reveal">
          <div class="capImg"><img src="img/03_sub3.jpg"></div>
          <p class="capImgLabel">STEP 2 : 기공의뢰서 작성 · 치식 선택 · 발송물품 입력</p>
        </div>
      </div>
    </div>
  </section>
  <!-- 주문 관리 -->
  <section class="capBlock">
    <div class="inner">
      <div class="layoutSplit">
        <div class="splitText reveal">
          <div class="secNum">04 주문 관리</div>
          <div class="secTitle">기공소 관점의<br>주문 관리 화면</div>
          <p class="secDesc">기공소가 접수된 주문 전체를 관리하는 화면입니다. 기공소명·주문일·환자명·제작상태로 검색·필터링이 가능하며, 상태 배지(의뢰서 접수 / 의뢰서 확인 / 출고완료)로 진행 단계를 즉시 파악할 수 있습니다. D-day 표시로 마감 임박 주문을 한눈에 확인할 수 있도록 했습니다.</p>
        </div>
        <div class="capImgWrap reveal">
          <div class="capImg"><img src="img/03_sub4.jpg"></div>
          <p class="capImgLabel">주문 관리 : 검색 필터 · 상태 배지 · D-day 표시</p>
        </div>
      </div>
    </div>
  </section>
  <!-- 청구서 -->
  <section class="capBlock">
    <div class="inner">
      <div class="layoutSplit reverse">
        <div class="splitText reveal">
          <div class="secNum">05 청구서 관리</div>
          <div class="secTitle">정산까지 연결되는<br>청구서 관리</div>
          <p class="secDesc">출고 완료된 주문을 기준으로 청구서를 자동 생성하고, 발행·승인·정산 상태를 단계적으로 관리합니다.<br><br>묶음 청구 구조를 테이블 내에서 시각적으로 그루핑하여 복잡한 정산 내역도 직관적으로 파악할 수 있도록 했습니다. 청구 금액, 상태, 정산 유형이 한 행에 정리되어 불필요한 페이지 이동을 없앴습니다.</p>   
        </div>
        <div class="capImgWrap reveal">     
          <div class="capImg"><img src="img/03_sub5.jpg"></div>
          <p class="capImgLabel">청구서 관리 : 발행 · 승인 · 정산 상태 관리</p>
        </div>
      </div>
    </div>
  </section>
</section>
<?php include("../../inc/footer.php") ?>