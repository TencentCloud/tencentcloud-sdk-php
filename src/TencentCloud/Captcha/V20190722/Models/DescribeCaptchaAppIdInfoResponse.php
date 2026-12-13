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
 * DescribeCaptchaAppIdInfo返回参数结构体
 *
 * @method string getSchemeColor() 获取<p>界面风格</p>
 * @method void setSchemeColor(string $SchemeColor) 设置<p>界面风格</p>
 * @method integer getLanguage() 获取<p>语言</p>
 * @method void setLanguage(integer $Language) 设置<p>语言</p>
 * @method integer getSceneType() 获取<p>场景</p>
 * @method void setSceneType(integer $SceneType) 设置<p>场景</p>
 * @method integer getEvilInterceptGrade() 获取<p>防控风险等级</p>
 * @method void setEvilInterceptGrade(integer $EvilInterceptGrade) 设置<p>防控风险等级</p>
 * @method integer getSmartVerify() 获取<p>智能验证</p>
 * @method void setSmartVerify(integer $SmartVerify) 设置<p>智能验证</p>
 * @method integer getSmartEngine() 获取<p>智能引擎</p>
 * @method void setSmartEngine(integer $SmartEngine) 设置<p>智能引擎</p>
 * @method integer getCapType() 获取<p>验证码类型</p>
 * @method void setCapType(integer $CapType) 设置<p>验证码类型</p>
 * @method string getAppName() 获取<p>应用名称</p>
 * @method void setAppName(string $AppName) 设置<p>应用名称</p>
 * @method string getDomainLimit() 获取<p>域名限制</p>
 * @method void setDomainLimit(string $DomainLimit) 设置<p>域名限制</p>
 * @method array getMailAlarm() 获取<p>邮件告警</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMailAlarm(array $MailAlarm) 设置<p>邮件告警</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTrafficThreshold() 获取<p>流量控制</p>
 * @method void setTrafficThreshold(integer $TrafficThreshold) 设置<p>流量控制</p>
 * @method string getEncryptKey() 获取<p>加密key</p>
 * @method void setEncryptKey(string $EncryptKey) 设置<p>加密key</p>
 * @method integer getTopFullScreen() 获取<p>是否全屏</p>
 * @method void setTopFullScreen(integer $TopFullScreen) 设置<p>是否全屏</p>
 * @method integer getCaptchaCode() 获取<p>成功返回0 其它失败</p>
 * @method void setCaptchaCode(integer $CaptchaCode) 设置<p>成功返回0 其它失败</p>
 * @method string getCaptchaMsg() 获取<p>返回操作信息</p>
 * @method void setCaptchaMsg(string $CaptchaMsg) 设置<p>返回操作信息</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeCaptchaAppIdInfoResponse extends AbstractModel
{
    /**
     * @var string <p>界面风格</p>
     */
    public $SchemeColor;

    /**
     * @var integer <p>语言</p>
     */
    public $Language;

    /**
     * @var integer <p>场景</p>
     */
    public $SceneType;

    /**
     * @var integer <p>防控风险等级</p>
     */
    public $EvilInterceptGrade;

    /**
     * @var integer <p>智能验证</p>
     */
    public $SmartVerify;

    /**
     * @var integer <p>智能引擎</p>
     */
    public $SmartEngine;

    /**
     * @var integer <p>验证码类型</p>
     */
    public $CapType;

    /**
     * @var string <p>应用名称</p>
     */
    public $AppName;

    /**
     * @var string <p>域名限制</p>
     */
    public $DomainLimit;

    /**
     * @var array <p>邮件告警</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MailAlarm;

    /**
     * @var integer <p>流量控制</p>
     */
    public $TrafficThreshold;

    /**
     * @var string <p>加密key</p>
     */
    public $EncryptKey;

    /**
     * @var integer <p>是否全屏</p>
     */
    public $TopFullScreen;

    /**
     * @var integer <p>成功返回0 其它失败</p>
     */
    public $CaptchaCode;

    /**
     * @var string <p>返回操作信息</p>
     */
    public $CaptchaMsg;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $SchemeColor <p>界面风格</p>
     * @param integer $Language <p>语言</p>
     * @param integer $SceneType <p>场景</p>
     * @param integer $EvilInterceptGrade <p>防控风险等级</p>
     * @param integer $SmartVerify <p>智能验证</p>
     * @param integer $SmartEngine <p>智能引擎</p>
     * @param integer $CapType <p>验证码类型</p>
     * @param string $AppName <p>应用名称</p>
     * @param string $DomainLimit <p>域名限制</p>
     * @param array $MailAlarm <p>邮件告警</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TrafficThreshold <p>流量控制</p>
     * @param string $EncryptKey <p>加密key</p>
     * @param integer $TopFullScreen <p>是否全屏</p>
     * @param integer $CaptchaCode <p>成功返回0 其它失败</p>
     * @param string $CaptchaMsg <p>返回操作信息</p>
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
        if (array_key_exists("SchemeColor",$param) and $param["SchemeColor"] !== null) {
            $this->SchemeColor = $param["SchemeColor"];
        }

        if (array_key_exists("Language",$param) and $param["Language"] !== null) {
            $this->Language = $param["Language"];
        }

        if (array_key_exists("SceneType",$param) and $param["SceneType"] !== null) {
            $this->SceneType = $param["SceneType"];
        }

        if (array_key_exists("EvilInterceptGrade",$param) and $param["EvilInterceptGrade"] !== null) {
            $this->EvilInterceptGrade = $param["EvilInterceptGrade"];
        }

        if (array_key_exists("SmartVerify",$param) and $param["SmartVerify"] !== null) {
            $this->SmartVerify = $param["SmartVerify"];
        }

        if (array_key_exists("SmartEngine",$param) and $param["SmartEngine"] !== null) {
            $this->SmartEngine = $param["SmartEngine"];
        }

        if (array_key_exists("CapType",$param) and $param["CapType"] !== null) {
            $this->CapType = $param["CapType"];
        }

        if (array_key_exists("AppName",$param) and $param["AppName"] !== null) {
            $this->AppName = $param["AppName"];
        }

        if (array_key_exists("DomainLimit",$param) and $param["DomainLimit"] !== null) {
            $this->DomainLimit = $param["DomainLimit"];
        }

        if (array_key_exists("MailAlarm",$param) and $param["MailAlarm"] !== null) {
            $this->MailAlarm = $param["MailAlarm"];
        }

        if (array_key_exists("TrafficThreshold",$param) and $param["TrafficThreshold"] !== null) {
            $this->TrafficThreshold = $param["TrafficThreshold"];
        }

        if (array_key_exists("EncryptKey",$param) and $param["EncryptKey"] !== null) {
            $this->EncryptKey = $param["EncryptKey"];
        }

        if (array_key_exists("TopFullScreen",$param) and $param["TopFullScreen"] !== null) {
            $this->TopFullScreen = $param["TopFullScreen"];
        }

        if (array_key_exists("CaptchaCode",$param) and $param["CaptchaCode"] !== null) {
            $this->CaptchaCode = $param["CaptchaCode"];
        }

        if (array_key_exists("CaptchaMsg",$param) and $param["CaptchaMsg"] !== null) {
            $this->CaptchaMsg = $param["CaptchaMsg"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
