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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeApiKey返回参数结构体
 *
 * @method string getApiKeyId() 获取<p>API 密钥 ID。</p>
 * @method void setApiKeyId(string $ApiKeyId) 设置<p>API 密钥 ID。</p>
 * @method string getName() 获取<p>名称。</p>
 * @method void setName(string $Name) 设置<p>名称。</p>
 * @method string getApiKey() 获取<p>API 密钥值（明文）。</p>
 * @method void setApiKey(string $ApiKey) 设置<p>API 密钥值（明文）。</p>
 * @method string getRemark() 获取<p>备注。</p>
 * @method void setRemark(string $Remark) 设置<p>备注。</p>
 * @method string getPlatform() 获取<p>平台类型。枚举：maas</p>
 * @method void setPlatform(string $Platform) 设置<p>平台类型。枚举：maas</p>
 * @method string getUin() 获取<p>主账号。</p>
 * @method void setUin(string $Uin) 设置<p>主账号。</p>
 * @method string getSubUin() 获取<p>子账号。</p>
 * @method void setSubUin(string $SubUin) 设置<p>子账号。</p>
 * @method string getStatus() 获取<p>状态。取值：enable（启用）、disable（禁用）。</p>
 * @method void setStatus(string $Status) 设置<p>状态。取值：enable（启用）、disable（禁用）。</p>
 * @method string getBindType() 获取<p>绑定类型。取值：all（全部模型和接入点）、model_all_endpoint_custom（全部模型+自定义接入点）、model_custom_endpoint_all（自定义模型+全部接入点）、model_custom_endpoint_custom（自定义模型+自定义接入点）。</p>
 * @method void setBindType(string $BindType) 设置<p>绑定类型。取值：all（全部模型和接入点）、model_all_endpoint_custom（全部模型+自定义接入点）、model_custom_endpoint_all（自定义模型+全部接入点）、model_custom_endpoint_custom（自定义模型+自定义接入点）。</p>
 * @method string getCreateTime() 获取<p>创建时间。格式：YYYY-MM-DD HH:mm:ss。</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间。格式：YYYY-MM-DD HH:mm:ss。</p>
 * @method string getUpdateTime() 获取<p>更新时间。格式：YYYY-MM-DD HH:mm:ss。</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>更新时间。格式：YYYY-MM-DD HH:mm:ss。</p>
 * @method string getAppId() 获取<p>应用 ID。</p>
 * @method void setAppId(string $AppId) 设置<p>应用 ID。</p>
 * @method boolean getEditable() 获取<p>是否可编辑。true 表示可编辑，false 表示不可编辑。</p>
 * @method void setEditable(boolean $Editable) 设置<p>是否可编辑。true 表示可编辑，false 表示不可编辑。</p>
 * @method array getBindingItems() 获取<p>绑定资源列表，区分 endpoint 和 model 类型。</p>
 * @method void setBindingItems(array $BindingItems) 设置<p>绑定资源列表，区分 endpoint 和 model 类型。</p>
 * @method array getIpWhitelist() 获取<p>IP 白名单列表。支持 IPv4和 CIDR 格式。空数组表示不限制 IP。</p>
 * @method void setIpWhitelist(array $IpWhitelist) 设置<p>IP 白名单列表。支持 IPv4和 CIDR 格式。空数组表示不限制 IP。</p>
 * @method string getCreator() 获取<p>当Platform为maas时该字段为空</p>
 * @method void setCreator(string $Creator) 设置<p>当Platform为maas时该字段为空</p>
 * @method array getQuotaSet() 获取<p>Token 限额多维度信息。未配置限额时不返回该字段。</p>
 * @method void setQuotaSet(array $QuotaSet) 设置<p>Token 限额多维度信息。未配置限额时不返回该字段。</p>
 * @method string getQuotaStatus() 获取<p>Token 限额状态。空字符串表示未配置任何限额包；active 表示已配置且当前可用；inactive 表示已配置但额度耗尽</p>
 * @method void setQuotaStatus(string $QuotaStatus) 设置<p>Token 限额状态。空字符串表示未配置任何限额包；active 表示已配置且当前可用；inactive 表示已配置但额度耗尽</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeApiKeyResponse extends AbstractModel
{
    /**
     * @var string <p>API 密钥 ID。</p>
     */
    public $ApiKeyId;

    /**
     * @var string <p>名称。</p>
     */
    public $Name;

    /**
     * @var string <p>API 密钥值（明文）。</p>
     */
    public $ApiKey;

    /**
     * @var string <p>备注。</p>
     */
    public $Remark;

    /**
     * @var string <p>平台类型。枚举：maas</p>
     */
    public $Platform;

    /**
     * @var string <p>主账号。</p>
     */
    public $Uin;

    /**
     * @var string <p>子账号。</p>
     */
    public $SubUin;

    /**
     * @var string <p>状态。取值：enable（启用）、disable（禁用）。</p>
     */
    public $Status;

    /**
     * @var string <p>绑定类型。取值：all（全部模型和接入点）、model_all_endpoint_custom（全部模型+自定义接入点）、model_custom_endpoint_all（自定义模型+全部接入点）、model_custom_endpoint_custom（自定义模型+自定义接入点）。</p>
     */
    public $BindType;

    /**
     * @var string <p>创建时间。格式：YYYY-MM-DD HH:mm:ss。</p>
     */
    public $CreateTime;

    /**
     * @var string <p>更新时间。格式：YYYY-MM-DD HH:mm:ss。</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>应用 ID。</p>
     */
    public $AppId;

    /**
     * @var boolean <p>是否可编辑。true 表示可编辑，false 表示不可编辑。</p>
     */
    public $Editable;

    /**
     * @var array <p>绑定资源列表，区分 endpoint 和 model 类型。</p>
     */
    public $BindingItems;

    /**
     * @var array <p>IP 白名单列表。支持 IPv4和 CIDR 格式。空数组表示不限制 IP。</p>
     */
    public $IpWhitelist;

    /**
     * @var string <p>当Platform为maas时该字段为空</p>
     */
    public $Creator;

    /**
     * @var array <p>Token 限额多维度信息。未配置限额时不返回该字段。</p>
     */
    public $QuotaSet;

    /**
     * @var string <p>Token 限额状态。空字符串表示未配置任何限额包；active 表示已配置且当前可用；inactive 表示已配置但额度耗尽</p>
     */
    public $QuotaStatus;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $ApiKeyId <p>API 密钥 ID。</p>
     * @param string $Name <p>名称。</p>
     * @param string $ApiKey <p>API 密钥值（明文）。</p>
     * @param string $Remark <p>备注。</p>
     * @param string $Platform <p>平台类型。枚举：maas</p>
     * @param string $Uin <p>主账号。</p>
     * @param string $SubUin <p>子账号。</p>
     * @param string $Status <p>状态。取值：enable（启用）、disable（禁用）。</p>
     * @param string $BindType <p>绑定类型。取值：all（全部模型和接入点）、model_all_endpoint_custom（全部模型+自定义接入点）、model_custom_endpoint_all（自定义模型+全部接入点）、model_custom_endpoint_custom（自定义模型+自定义接入点）。</p>
     * @param string $CreateTime <p>创建时间。格式：YYYY-MM-DD HH:mm:ss。</p>
     * @param string $UpdateTime <p>更新时间。格式：YYYY-MM-DD HH:mm:ss。</p>
     * @param string $AppId <p>应用 ID。</p>
     * @param boolean $Editable <p>是否可编辑。true 表示可编辑，false 表示不可编辑。</p>
     * @param array $BindingItems <p>绑定资源列表，区分 endpoint 和 model 类型。</p>
     * @param array $IpWhitelist <p>IP 白名单列表。支持 IPv4和 CIDR 格式。空数组表示不限制 IP。</p>
     * @param string $Creator <p>当Platform为maas时该字段为空</p>
     * @param array $QuotaSet <p>Token 限额多维度信息。未配置限额时不返回该字段。</p>
     * @param string $QuotaStatus <p>Token 限额状态。空字符串表示未配置任何限额包；active 表示已配置且当前可用；inactive 表示已配置但额度耗尽</p>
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
        if (array_key_exists("ApiKeyId",$param) and $param["ApiKeyId"] !== null) {
            $this->ApiKeyId = $param["ApiKeyId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ApiKey",$param) and $param["ApiKey"] !== null) {
            $this->ApiKey = $param["ApiKey"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("Platform",$param) and $param["Platform"] !== null) {
            $this->Platform = $param["Platform"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("SubUin",$param) and $param["SubUin"] !== null) {
            $this->SubUin = $param["SubUin"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("BindType",$param) and $param["BindType"] !== null) {
            $this->BindType = $param["BindType"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("Editable",$param) and $param["Editable"] !== null) {
            $this->Editable = $param["Editable"];
        }

        if (array_key_exists("BindingItems",$param) and $param["BindingItems"] !== null) {
            $this->BindingItems = [];
            foreach ($param["BindingItems"] as $key => $value){
                $obj = new BindingItem();
                $obj->deserialize($value);
                array_push($this->BindingItems, $obj);
            }
        }

        if (array_key_exists("IpWhitelist",$param) and $param["IpWhitelist"] !== null) {
            $this->IpWhitelist = $param["IpWhitelist"];
        }

        if (array_key_exists("Creator",$param) and $param["Creator"] !== null) {
            $this->Creator = $param["Creator"];
        }

        if (array_key_exists("QuotaSet",$param) and $param["QuotaSet"] !== null) {
            $this->QuotaSet = [];
            foreach ($param["QuotaSet"] as $key => $value){
                $obj = new QuotaInfo();
                $obj->deserialize($value);
                array_push($this->QuotaSet, $obj);
            }
        }

        if (array_key_exists("QuotaStatus",$param) and $param["QuotaStatus"] !== null) {
            $this->QuotaStatus = $param["QuotaStatus"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
