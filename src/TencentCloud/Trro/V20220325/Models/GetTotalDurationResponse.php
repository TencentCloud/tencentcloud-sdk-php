<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Trro\V20220325\Models;
use TencentCloud\Common\AbstractModel;

/**
 * GetTotalDuration返回参数结构体
 *
 * @method integer getVoice() 获取<p>语音:min</p>
 * @method void setVoice(integer $Voice) 设置<p>语音:min</p>
 * @method integer getSD() 获取<p>标清:min</p>
 * @method void setSD(integer $SD) 设置<p>标清:min</p>
 * @method integer getHD() 获取<p>高清:min</p>
 * @method void setHD(integer $HD) 设置<p>高清:min</p>
 * @method integer getFHD() 获取<p>超高清:min</p>
 * @method void setFHD(integer $FHD) 设置<p>超高清:min</p>
 * @method integer getTwoK() 获取<p>2k:min</p>
 * @method void setTwoK(integer $TwoK) 设置<p>2k:min</p>
 * @method integer getFourK() 获取<p>4k:min</p>
 * @method void setFourK(integer $FourK) 设置<p>4k:min</p>
 * @method integer getOnline() 获取<p>在线时长:min</p>
 * @method void setOnline(integer $Online) 设置<p>在线时长:min</p>
 * @method integer getMultiSD() 获取<p>多网标清:min</p>
 * @method void setMultiSD(integer $MultiSD) 设置<p>多网标清:min</p>
 * @method integer getMultiHD() 获取<p>多网高清:min</p>
 * @method void setMultiHD(integer $MultiHD) 设置<p>多网高清:min</p>
 * @method integer getMultiFHD() 获取<p>多网超高清:min</p>
 * @method void setMultiFHD(integer $MultiFHD) 设置<p>多网超高清:min</p>
 * @method integer getMultiTwoK() 获取<p>多网2k:min</p>
 * @method void setMultiTwoK(integer $MultiTwoK) 设置<p>多网2k:min</p>
 * @method integer getMultiFourK() 获取<p>多网4k:min</p>
 * @method void setMultiFourK(integer $MultiFourK) 设置<p>多网4k:min</p>
 * @method integer getMultiOnline() 获取<p>多网在线时长:min</p>
 * @method void setMultiOnline(integer $MultiOnline) 设置<p>多网在线时长:min</p>
 * @method integer getDeductDuration() 获取<p>总抵扣时长:min</p>
 * @method void setDeductDuration(integer $DeductDuration) 设置<p>总抵扣时长:min</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class GetTotalDurationResponse extends AbstractModel
{
    /**
     * @var integer <p>语音:min</p>
     */
    public $Voice;

    /**
     * @var integer <p>标清:min</p>
     */
    public $SD;

    /**
     * @var integer <p>高清:min</p>
     */
    public $HD;

    /**
     * @var integer <p>超高清:min</p>
     */
    public $FHD;

    /**
     * @var integer <p>2k:min</p>
     */
    public $TwoK;

    /**
     * @var integer <p>4k:min</p>
     */
    public $FourK;

    /**
     * @var integer <p>在线时长:min</p>
     */
    public $Online;

    /**
     * @var integer <p>多网标清:min</p>
     */
    public $MultiSD;

    /**
     * @var integer <p>多网高清:min</p>
     */
    public $MultiHD;

    /**
     * @var integer <p>多网超高清:min</p>
     */
    public $MultiFHD;

    /**
     * @var integer <p>多网2k:min</p>
     */
    public $MultiTwoK;

    /**
     * @var integer <p>多网4k:min</p>
     */
    public $MultiFourK;

    /**
     * @var integer <p>多网在线时长:min</p>
     */
    public $MultiOnline;

    /**
     * @var integer <p>总抵扣时长:min</p>
     */
    public $DeductDuration;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $Voice <p>语音:min</p>
     * @param integer $SD <p>标清:min</p>
     * @param integer $HD <p>高清:min</p>
     * @param integer $FHD <p>超高清:min</p>
     * @param integer $TwoK <p>2k:min</p>
     * @param integer $FourK <p>4k:min</p>
     * @param integer $Online <p>在线时长:min</p>
     * @param integer $MultiSD <p>多网标清:min</p>
     * @param integer $MultiHD <p>多网高清:min</p>
     * @param integer $MultiFHD <p>多网超高清:min</p>
     * @param integer $MultiTwoK <p>多网2k:min</p>
     * @param integer $MultiFourK <p>多网4k:min</p>
     * @param integer $MultiOnline <p>多网在线时长:min</p>
     * @param integer $DeductDuration <p>总抵扣时长:min</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("Voice",$param) and $param["Voice"] !== null) {
            $this->Voice = $param["Voice"];
        }

        if (array_key_exists("SD",$param) and $param["SD"] !== null) {
            $this->SD = $param["SD"];
        }

        if (array_key_exists("HD",$param) and $param["HD"] !== null) {
            $this->HD = $param["HD"];
        }

        if (array_key_exists("FHD",$param) and $param["FHD"] !== null) {
            $this->FHD = $param["FHD"];
        }

        if (array_key_exists("TwoK",$param) and $param["TwoK"] !== null) {
            $this->TwoK = $param["TwoK"];
        }

        if (array_key_exists("FourK",$param) and $param["FourK"] !== null) {
            $this->FourK = $param["FourK"];
        }

        if (array_key_exists("Online",$param) and $param["Online"] !== null) {
            $this->Online = $param["Online"];
        }

        if (array_key_exists("MultiSD",$param) and $param["MultiSD"] !== null) {
            $this->MultiSD = $param["MultiSD"];
        }

        if (array_key_exists("MultiHD",$param) and $param["MultiHD"] !== null) {
            $this->MultiHD = $param["MultiHD"];
        }

        if (array_key_exists("MultiFHD",$param) and $param["MultiFHD"] !== null) {
            $this->MultiFHD = $param["MultiFHD"];
        }

        if (array_key_exists("MultiTwoK",$param) and $param["MultiTwoK"] !== null) {
            $this->MultiTwoK = $param["MultiTwoK"];
        }

        if (array_key_exists("MultiFourK",$param) and $param["MultiFourK"] !== null) {
            $this->MultiFourK = $param["MultiFourK"];
        }

        if (array_key_exists("MultiOnline",$param) and $param["MultiOnline"] !== null) {
            $this->MultiOnline = $param["MultiOnline"];
        }

        if (array_key_exists("DeductDuration",$param) and $param["DeductDuration"] !== null) {
            $this->DeductDuration = $param["DeductDuration"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
