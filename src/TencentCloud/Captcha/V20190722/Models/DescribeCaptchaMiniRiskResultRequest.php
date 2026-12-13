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
 * DescribeCaptchaMiniRiskResult请求参数结构体
 *
 * @method integer getCaptchaType() 获取<p>固定填值：9（滑块验证码）</p>
 * @method void setCaptchaType(integer $CaptchaType) 设置<p>固定填值：9（滑块验证码）</p>
 * @method string getTicket() 获取<p>验证码返回给用户的票据</p>
 * @method void setTicket(string $Ticket) 设置<p>验证码返回给用户的票据</p>
 * @method string getUserIp() 获取<p>业务侧获取到的验证码使用者的外网IP</p>
 * @method void setUserIp(string $UserIp) 设置<p>业务侧获取到的验证码使用者的外网IP</p>
 * @method integer getCaptchaAppId() 获取<p>验证码应用APPID</p>
 * @method void setCaptchaAppId(integer $CaptchaAppId) 设置<p>验证码应用APPID</p>
 * @method string getAppSecretKey() 获取<p>用于服务器端校验验证码票据的验证密钥，请妥善保密，请勿泄露给第三方</p>
 * @method void setAppSecretKey(string $AppSecretKey) 设置<p>用于服务器端校验验证码票据的验证密钥，请妥善保密，请勿泄露给第三方</p>
 * @method integer getBusinessId() 获取<p>业务 ID，网站或应用在多个业务中使用此服务，通过此 ID 区分统计数据</p>
 * @method void setBusinessId(integer $BusinessId) 设置<p>业务 ID，网站或应用在多个业务中使用此服务，通过此 ID 区分统计数据</p>
 * @method integer getSceneId() 获取<p>场景 ID，网站或应用的业务下有多个场景使用此服务，通过此 ID 区分统计数据</p>
 * @method void setSceneId(integer $SceneId) 设置<p>场景 ID，网站或应用的业务下有多个场景使用此服务，通过此 ID 区分统计数据</p>
 * @method string getMacAddress() 获取<p>mac 地址或设备唯一标识</p>
 * @method void setMacAddress(string $MacAddress) 设置<p>mac 地址或设备唯一标识</p>
 * @method string getImei() 获取<p>手机设备号</p>
 * @method void setImei(string $Imei) 设置<p>手机设备号</p>
 * @method integer getSceneCode() 获取<p>验证场景：1 活动防刷场景，2 登录保护场景，3 注册保护场景。根据需求选择场景参数。</p>
 * @method void setSceneCode(integer $SceneCode) 设置<p>验证场景：1 活动防刷场景，2 登录保护场景，3 注册保护场景。根据需求选择场景参数。</p>
 * @method string getWeChatOpenId() 获取<p>用户操作来源的微信开放账号</p>
 * @method void setWeChatOpenId(string $WeChatOpenId) 设置<p>用户操作来源的微信开放账号</p>
 */
class DescribeCaptchaMiniRiskResultRequest extends AbstractModel
{
    /**
     * @var integer <p>固定填值：9（滑块验证码）</p>
     */
    public $CaptchaType;

    /**
     * @var string <p>验证码返回给用户的票据</p>
     */
    public $Ticket;

    /**
     * @var string <p>业务侧获取到的验证码使用者的外网IP</p>
     */
    public $UserIp;

    /**
     * @var integer <p>验证码应用APPID</p>
     */
    public $CaptchaAppId;

    /**
     * @var string <p>用于服务器端校验验证码票据的验证密钥，请妥善保密，请勿泄露给第三方</p>
     */
    public $AppSecretKey;

    /**
     * @var integer <p>业务 ID，网站或应用在多个业务中使用此服务，通过此 ID 区分统计数据</p>
     */
    public $BusinessId;

    /**
     * @var integer <p>场景 ID，网站或应用的业务下有多个场景使用此服务，通过此 ID 区分统计数据</p>
     */
    public $SceneId;

    /**
     * @var string <p>mac 地址或设备唯一标识</p>
     */
    public $MacAddress;

    /**
     * @var string <p>手机设备号</p>
     */
    public $Imei;

    /**
     * @var integer <p>验证场景：1 活动防刷场景，2 登录保护场景，3 注册保护场景。根据需求选择场景参数。</p>
     */
    public $SceneCode;

    /**
     * @var string <p>用户操作来源的微信开放账号</p>
     */
    public $WeChatOpenId;

    /**
     * @param integer $CaptchaType <p>固定填值：9（滑块验证码）</p>
     * @param string $Ticket <p>验证码返回给用户的票据</p>
     * @param string $UserIp <p>业务侧获取到的验证码使用者的外网IP</p>
     * @param integer $CaptchaAppId <p>验证码应用APPID</p>
     * @param string $AppSecretKey <p>用于服务器端校验验证码票据的验证密钥，请妥善保密，请勿泄露给第三方</p>
     * @param integer $BusinessId <p>业务 ID，网站或应用在多个业务中使用此服务，通过此 ID 区分统计数据</p>
     * @param integer $SceneId <p>场景 ID，网站或应用的业务下有多个场景使用此服务，通过此 ID 区分统计数据</p>
     * @param string $MacAddress <p>mac 地址或设备唯一标识</p>
     * @param string $Imei <p>手机设备号</p>
     * @param integer $SceneCode <p>验证场景：1 活动防刷场景，2 登录保护场景，3 注册保护场景。根据需求选择场景参数。</p>
     * @param string $WeChatOpenId <p>用户操作来源的微信开放账号</p>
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
        if (array_key_exists("CaptchaType",$param) and $param["CaptchaType"] !== null) {
            $this->CaptchaType = $param["CaptchaType"];
        }

        if (array_key_exists("Ticket",$param) and $param["Ticket"] !== null) {
            $this->Ticket = $param["Ticket"];
        }

        if (array_key_exists("UserIp",$param) and $param["UserIp"] !== null) {
            $this->UserIp = $param["UserIp"];
        }

        if (array_key_exists("CaptchaAppId",$param) and $param["CaptchaAppId"] !== null) {
            $this->CaptchaAppId = $param["CaptchaAppId"];
        }

        if (array_key_exists("AppSecretKey",$param) and $param["AppSecretKey"] !== null) {
            $this->AppSecretKey = $param["AppSecretKey"];
        }

        if (array_key_exists("BusinessId",$param) and $param["BusinessId"] !== null) {
            $this->BusinessId = $param["BusinessId"];
        }

        if (array_key_exists("SceneId",$param) and $param["SceneId"] !== null) {
            $this->SceneId = $param["SceneId"];
        }

        if (array_key_exists("MacAddress",$param) and $param["MacAddress"] !== null) {
            $this->MacAddress = $param["MacAddress"];
        }

        if (array_key_exists("Imei",$param) and $param["Imei"] !== null) {
            $this->Imei = $param["Imei"];
        }

        if (array_key_exists("SceneCode",$param) and $param["SceneCode"] !== null) {
            $this->SceneCode = $param["SceneCode"];
        }

        if (array_key_exists("WeChatOpenId",$param) and $param["WeChatOpenId"] !== null) {
            $this->WeChatOpenId = $param["WeChatOpenId"];
        }
    }
}
