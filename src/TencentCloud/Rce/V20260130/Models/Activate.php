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
namespace TencentCloud\Rce\V20260130\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 激活事件
 *
 * @method string getActivationType() 获取广告激活类型。示例：first_install（首次安装）、reinstall（重复安装）、upgrade（升级）
 * @method void setActivationType(string $ActivationType) 设置广告激活类型。示例：first_install（首次安装）、reinstall（重复安装）、upgrade（升级）
 * @method string getAdvertiserId() 获取广告主标识
 * @method void setAdvertiserId(string $AdvertiserId) 设置广告主标识
 * @method string getAdvertisingId() 获取广告标识符，如 OAID、IDFA、CAID 的值
 * @method void setAdvertisingId(string $AdvertisingId) 设置广告标识符，如 OAID、IDFA、CAID 的值
 * @method string getAdvertisingType() 获取广告标识符类型。示例：OAID、IDFA、CAID
 * @method void setAdvertisingType(string $AdvertisingType) 设置广告标识符类型。示例：OAID、IDFA、CAID
 * @method string getBillingType() 获取广告结算方式。示例：CPA、CPC、CPI、CPS、oCPX
 * @method void setBillingType(string $BillingType) 设置广告结算方式。示例：CPA、CPC、CPI、CPS、oCPX
 * @method string getCampaignId() 获取广告系列ID
 * @method void setCampaignId(string $CampaignId) 设置广告系列ID
 * @method string getChannelId() 获取广告渠道标识（媒体/联盟/应用市场）
 * @method void setChannelId(string $ChannelId) 设置广告渠道标识（媒体/联盟/应用市场）
 * @method string getChannelType() 获取广告渠道类型。示例：feed、app_store、alliance、agency、own
 * @method void setChannelType(string $ChannelType) 设置广告渠道类型。示例：feed、app_store、alliance、agency、own
 * @method string getClickId() 获取媒体点击标识
 * @method void setClickId(string $ClickId) 设置媒体点击标识
 * @method integer getClickTimestamp() 获取广告点击时间，毫秒级时间戳
 * @method void setClickTimestamp(integer $ClickTimestamp) 设置广告点击时间，毫秒级时间戳
 * @method array getCust() 获取与RCE-PRO约定的定制化信息。为K:V格式的对象数组
 * @method void setCust(array $Cust) 设置与RCE-PRO约定的定制化信息。为K:V格式的对象数组
 * @method integer getInstallTimestamp() 获取应用启动时间，毫秒级时间戳
 * @method void setInstallTimestamp(integer $InstallTimestamp) 设置应用启动时间，毫秒级时间戳
 * @method string getSubChannelId() 获取广告子渠道标识（子渠道/渠道包）
 * @method void setSubChannelId(string $SubChannelId) 设置广告子渠道标识（子渠道/渠道包）
 */
class Activate extends AbstractModel
{
    /**
     * @var string 广告激活类型。示例：first_install（首次安装）、reinstall（重复安装）、upgrade（升级）
     */
    public $ActivationType;

    /**
     * @var string 广告主标识
     */
    public $AdvertiserId;

    /**
     * @var string 广告标识符，如 OAID、IDFA、CAID 的值
     */
    public $AdvertisingId;

    /**
     * @var string 广告标识符类型。示例：OAID、IDFA、CAID
     */
    public $AdvertisingType;

    /**
     * @var string 广告结算方式。示例：CPA、CPC、CPI、CPS、oCPX
     */
    public $BillingType;

    /**
     * @var string 广告系列ID
     */
    public $CampaignId;

    /**
     * @var string 广告渠道标识（媒体/联盟/应用市场）
     */
    public $ChannelId;

    /**
     * @var string 广告渠道类型。示例：feed、app_store、alliance、agency、own
     */
    public $ChannelType;

    /**
     * @var string 媒体点击标识
     */
    public $ClickId;

    /**
     * @var integer 广告点击时间，毫秒级时间戳
     */
    public $ClickTimestamp;

    /**
     * @var array 与RCE-PRO约定的定制化信息。为K:V格式的对象数组
     */
    public $Cust;

    /**
     * @var integer 应用启动时间，毫秒级时间戳
     */
    public $InstallTimestamp;

    /**
     * @var string 广告子渠道标识（子渠道/渠道包）
     */
    public $SubChannelId;

    /**
     * @param string $ActivationType 广告激活类型。示例：first_install（首次安装）、reinstall（重复安装）、upgrade（升级）
     * @param string $AdvertiserId 广告主标识
     * @param string $AdvertisingId 广告标识符，如 OAID、IDFA、CAID 的值
     * @param string $AdvertisingType 广告标识符类型。示例：OAID、IDFA、CAID
     * @param string $BillingType 广告结算方式。示例：CPA、CPC、CPI、CPS、oCPX
     * @param string $CampaignId 广告系列ID
     * @param string $ChannelId 广告渠道标识（媒体/联盟/应用市场）
     * @param string $ChannelType 广告渠道类型。示例：feed、app_store、alliance、agency、own
     * @param string $ClickId 媒体点击标识
     * @param integer $ClickTimestamp 广告点击时间，毫秒级时间戳
     * @param array $Cust 与RCE-PRO约定的定制化信息。为K:V格式的对象数组
     * @param integer $InstallTimestamp 应用启动时间，毫秒级时间戳
     * @param string $SubChannelId 广告子渠道标识（子渠道/渠道包）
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
        if (array_key_exists("ActivationType",$param) and $param["ActivationType"] !== null) {
            $this->ActivationType = $param["ActivationType"];
        }

        if (array_key_exists("AdvertiserId",$param) and $param["AdvertiserId"] !== null) {
            $this->AdvertiserId = $param["AdvertiserId"];
        }

        if (array_key_exists("AdvertisingId",$param) and $param["AdvertisingId"] !== null) {
            $this->AdvertisingId = $param["AdvertisingId"];
        }

        if (array_key_exists("AdvertisingType",$param) and $param["AdvertisingType"] !== null) {
            $this->AdvertisingType = $param["AdvertisingType"];
        }

        if (array_key_exists("BillingType",$param) and $param["BillingType"] !== null) {
            $this->BillingType = $param["BillingType"];
        }

        if (array_key_exists("CampaignId",$param) and $param["CampaignId"] !== null) {
            $this->CampaignId = $param["CampaignId"];
        }

        if (array_key_exists("ChannelId",$param) and $param["ChannelId"] !== null) {
            $this->ChannelId = $param["ChannelId"];
        }

        if (array_key_exists("ChannelType",$param) and $param["ChannelType"] !== null) {
            $this->ChannelType = $param["ChannelType"];
        }

        if (array_key_exists("ClickId",$param) and $param["ClickId"] !== null) {
            $this->ClickId = $param["ClickId"];
        }

        if (array_key_exists("ClickTimestamp",$param) and $param["ClickTimestamp"] !== null) {
            $this->ClickTimestamp = $param["ClickTimestamp"];
        }

        if (array_key_exists("Cust",$param) and $param["Cust"] !== null) {
            $this->Cust = [];
            foreach ($param["Cust"] as $key => $value){
                $obj = new Cust();
                $obj->deserialize($value);
                array_push($this->Cust, $obj);
            }
        }

        if (array_key_exists("InstallTimestamp",$param) and $param["InstallTimestamp"] !== null) {
            $this->InstallTimestamp = $param["InstallTimestamp"];
        }

        if (array_key_exists("SubChannelId",$param) and $param["SubChannelId"] !== null) {
            $this->SubChannelId = $param["SubChannelId"];
        }
    }
}
