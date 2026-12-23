<div class="dropdown">
    <button class="btn btn-secondary dropdown-toggle show" type="button" id="label-muc-bao-ve" data-bs-toggle="dropdown" aria-expanded="true">
        <p class="money-label"><span x-text="formatNum(parseInt(muc_bao_ve))">2,000,000,000</span> đồng
            <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 1.75L5 5.75L9 1.75" stroke="#717A97" stroke-width="2" stroke-linecap="round"></path>
            </svg>
        </p>
    </button>
    <ul class="dropdown-menu show" aria-labelledby="label-muc-bao-ve" data-popper-placement="bottom-start">
        <li x-on:click="reCall(300000000)"><p class="dropdown-item">300,000,000
                đồng</p></li>
        <li x-on:click="reCall(500000000)"><p class="dropdown-item">500,000,000
                đồng</p></li>
        <li x-on:click="reCall(1000000000)"><p class="dropdown-item">
                1,000,000,000 đồng</p></li>
        <li x-on:click="reCall(2000000000)"><p class="dropdown-item">
                2,000,000,000 đồng</p></li>
    </ul>
</div>
