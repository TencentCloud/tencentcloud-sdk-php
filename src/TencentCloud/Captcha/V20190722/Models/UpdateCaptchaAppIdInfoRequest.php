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
 * UpdateCaptchaAppIdInfo请求参数结构体
 *
 * @method integer getCaptchaAppId() 获取<p>验证码应用ID</p>
 * @method void setCaptchaAppId(integer $CaptchaAppId) 设置<p>验证码应用ID</p>
 * @method string getAppName() 获取<p>应用名</p>
 * @method void setAppName(string $AppName) 设置<p>应用名</p>
 * @method string getDomainLimit() 获取<p>域名限制</p>
 * @method void setDomainLimit(string $DomainLimit) 设置<p>域名限制</p>
 * @method integer getSceneType() 获取<p>场景类型</p>
 * @method void setSceneType(integer $SceneType) 设置<p>场景类型</p>
 * @method integer getCapType() 获取<p>验证码类型</p>
 * @method void setCapType(integer $CapType) 设置<p>验证码类型</p>
 * @method integer getEvilInterceptGrade() 获取<p>风险级别</p>
 * @method void setEvilInterceptGrade(integer $EvilInterceptGrade) 设置<p>风险级别</p>
 * @method integer getSmartVerify() 获取<p>智能检测</p>
 * @method void setSmartVerify(integer $SmartVerify) 设置<p>智能检测</p>
 * @method integer getSmartEngine() 获取<p>开启智能引擎</p>
 * @method void setSmartEngine(integer $SmartEngine) 设置<p>开启智能引擎</p>
 * @method string getSchemeColor() 获取<p>web风格</p>
 * @method void setSchemeColor(string $SchemeColor) 设置<p>web风格</p>
 * @method integer getCaptchaLanguage() 获取<p>语言</p>
 * @method void setCaptchaLanguage(integer $CaptchaLanguage) 设置<p>语言</p>
 * @method string getMailAlarm() 获取<p>告警邮箱</p>
 * @method void setMailAlarm(string $MailAlarm) 设置<p>告警邮箱</p>
 * @method integer getTopFullScreen() 获取<p>是否全屏</p>
 * @method void setTopFullScreen(integer $TopFullScreen) 设置<p>是否全屏</p>
 * @method integer getTrafficThreshold() 获取<p>流量限制</p>
 * @method void setTrafficThreshold(integer $TrafficThreshold) 设置<p>流量限制</p>
 */
class UpdateCaptchaAppIdInfoRequest extends AbstractModel
{
    /**
     * @var integer <p>验证码应用ID</p>
     */
    public $CaptchaAppId;

    /**
     * @var string <p>应用名</p>
     */
    public $AppName;

    /**
     * @var string <p>域名限制</p>
     */
    public $DomainLimit;

    /**
     * @var integer <p>场景类型</p>
     */
    public $SceneType;

    /**
     * @var integer <p>验证码类型</p>
     */
    public $CapType;

    /**
     * @var integer <p>风险级别</p>
     */
    public $EvilInterceptGrade;

    /**
     * @var integer <p>智能检测</p>
     */
    public $SmartVerify;

    /**
     * @var integer <p>开启智能引擎</p>
     */
    public $SmartEngine;

    /**
     * @var string <p>web风格</p>
     */
    public $SchemeColor;

    /**
     * @var integer <p>语言</p>
     */
    public $CaptchaLanguage;

    /**
     * @var string <p>告警邮箱</p>
     */
    public $MailAlarm;

    /**
     * @var integer <p>是否全屏</p>
     */
    public $TopFullScreen;

    /**
     * @var integer <p>流量限制</p>
     */
    public $TrafficThreshold;

    /**
     * @param integer $CaptchaAppId <p>验证码应用ID</p>
     * @param string $AppName <p>应用名</p>
     * @param string $DomainLimit <p>域名限制</p>
     * @param integer $SceneType <p>场景类型</p>
     * @param integer $CapType <p>验证码类型</p>
     * @param integer $EvilInterceptGrade <p>风险级别</p>
     * @param integer $SmartVerify <p>智能检测</p>
     * @param integer $SmartEngine <p>开启智能引擎</p>
     * @param string $SchemeColor <p>web风格</p>
     * @param integer $CaptchaLanguage <p>语言</p>
     * @param string $MailAlarm <p>告警邮箱</p>
     * @param integer $TopFullScreen <p>是否全屏</p>
     * @param integer $TrafficThreshold <p>流量限制</p>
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
        if (array_key_exists("CaptchaAppId",$param) and $param["CaptchaAppId"] !== null) {
            $this->CaptchaAppId = $param["CaptchaAppId"];
        }

        if (array_key_exists("AppName",$param) and $param["AppName"] !== null) {
            $this->AppName = $param["AppName"];
        }

        if (array_key_exists("DomainLimit",$param) and $param["DomainLimit"] !== null) {
            $this->DomainLimit = $param["DomainLimit"];
        }

        if (array_key_exists("SceneType",$param) and $param["SceneType"] !== null) {
            $this->SceneType = $param["SceneType"];
        }

        if (array_key_exists("CapType",$param) and $param["CapType"] !== null) {
            $this->CapType = $param["CapType"];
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

        if (array_key_exists("SchemeColor",$param) and $param["SchemeColor"] !== null) {
            $this->SchemeColor = $param["SchemeColor"];
        }

        if (array_key_exists("CaptchaLanguage",$param) and $param["CaptchaLanguage"] !== null) {
            $this->CaptchaLanguage = $param["CaptchaLanguage"];
        }

        if (array_key_exists("MailAlarm",$param) and $param["MailAlarm"] !== null) {
            $this->MailAlarm = $param["MailAlarm"];
        }

        if (array_key_exists("TopFullScreen",$param) and $param["TopFullScreen"] !== null) {
            $this->TopFullScreen = $param["TopFullScreen"];
        }

        if (array_key_exists("TrafficThreshold",$param) and $param["TrafficThreshold"] !== null) {
            $this->TrafficThreshold = $param["TrafficThreshold"];
        }
    }
}
