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
namespace TencentCloud\Captcha\V20190722\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeCaptchaMiniRiskResult返回参数结构体
 *
 * @method integer getCaptchaCode() 获取<p>1 ticket verification succeeded 票据验证成功<br>7 CaptchaAppId does not match 票据与验证码应用APPID不匹配<br>8 ticket expired 票据超时<br>10 ticket format error 票据格式不正确<br>15 ticket decryption failed 票据解密失败<br>16 CaptchaAppId wrong format 检查验证码应用APPID错误<br>21 ticket error 票据验证错误<br>25 bad visitor 策略拦截<br>26 system internal error 系统内部错误<br>100 param err 参数校验错误</p>
 * @method void setCaptchaCode(integer $CaptchaCode) 设置<p>1 ticket verification succeeded 票据验证成功<br>7 CaptchaAppId does not match 票据与验证码应用APPID不匹配<br>8 ticket expired 票据超时<br>10 ticket format error 票据格式不正确<br>15 ticket decryption failed 票据解密失败<br>16 CaptchaAppId wrong format 检查验证码应用APPID错误<br>21 ticket error 票据验证错误<br>25 bad visitor 策略拦截<br>26 system internal error 系统内部错误<br>100 param err 参数校验错误</p>
 * @method string getCaptchaMsg() 获取<p>状态描述及验证错误信息<br>注意：此字段可能返回 null，表示取不到有效值。</p>
 * @method void setCaptchaMsg(string $CaptchaMsg) 设置<p>状态描述及验证错误信息<br>注意：此字段可能返回 null，表示取不到有效值。</p>
 * @method OutputManageMarketingRiskValue getManageMarketingRiskValue() 获取<p>拦截策略返回信息<br>注意：此字段可能返回 null，表示取不到有效值。</p>
 * @method void setManageMarketingRiskValue(OutputManageMarketingRiskValue $ManageMarketingRiskValue) 设置<p>拦截策略返回信息<br>注意：此字段可能返回 null，表示取不到有效值。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeCaptchaMiniRiskResultResponse extends AbstractModel
{
    /**
     * @var integer <p>1 ticket verification succeeded 票据验证成功<br>7 CaptchaAppId does not match 票据与验证码应用APPID不匹配<br>8 ticket expired 票据超时<br>10 ticket format error 票据格式不正确<br>15 ticket decryption failed 票据解密失败<br>16 CaptchaAppId wrong format 检查验证码应用APPID错误<br>21 ticket error 票据验证错误<br>25 bad visitor 策略拦截<br>26 system internal error 系统内部错误<br>100 param err 参数校验错误</p>
     */
    public $CaptchaCode;

    /**
     * @var string <p>状态描述及验证错误信息<br>注意：此字段可能返回 null，表示取不到有效值。</p>
     */
    public $CaptchaMsg;

    /**
     * @var OutputManageMarketingRiskValue <p>拦截策略返回信息<br>注意：此字段可能返回 null，表示取不到有效值。</p>
     */
    public $ManageMarketingRiskValue;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $CaptchaCode <p>1 ticket verification succeeded 票据验证成功<br>7 CaptchaAppId does not match 票据与验证码应用APPID不匹配<br>8 ticket expired 票据超时<br>10 ticket format error 票据格式不正确<br>15 ticket decryption failed 票据解密失败<br>16 CaptchaAppId wrong format 检查验证码应用APPID错误<br>21 ticket error 票据验证错误<br>25 bad visitor 策略拦截<br>26 system internal error 系统内部错误<br>100 param err 参数校验错误</p>
     * @param string $CaptchaMsg <p>状态描述及验证错误信息<br>注意：此字段可能返回 null，表示取不到有效值。</p>
     * @param OutputManageMarketingRiskValue $ManageMarketingRiskValue <p>拦截策略返回信息<br>注意：此字段可能返回 null，表示取不到有效值。</p>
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
        if (array_key_exists("CaptchaCode",$param) and $param["CaptchaCode"] !== null) {
            $this->CaptchaCode = $param["CaptchaCode"];
        }

        if (array_key_exists("CaptchaMsg",$param) and $param["CaptchaMsg"] !== null) {
            $this->CaptchaMsg = $param["CaptchaMsg"];
        }

        if (array_key_exists("ManageMarketingRiskValue",$param) and $param["ManageMarketingRiskValue"] !== null) {
            $this->ManageMarketingRiskValue = new OutputManageMarketingRiskValue();
            $this->ManageMarketingRiskValue->deserialize($param["ManageMarketingRiskValue"]);
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
