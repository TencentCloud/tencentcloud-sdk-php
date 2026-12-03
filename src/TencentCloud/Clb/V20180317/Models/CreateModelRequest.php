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
namespace TencentCloud\Clb\V20180317\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateModel请求参数结构体
 *
 * @method string getAccessType() 获取<p>接入类型：PublicBYOK/PublicCustom/PrivateCustom</p>
 * @method void setAccessType(string $AccessType) 设置<p>接入类型：PublicBYOK/PublicCustom/PrivateCustom</p>
 * @method string getModelProvider() 获取<p>模型提供商</p>
 * @method void setModelProvider(string $ModelProvider) 设置<p>模型提供商</p>
 * @method array getModelIds() 获取<p>通用模型标识列表</p>
 * @method void setModelIds(array $ModelIds) 设置<p>通用模型标识列表</p>
 * @method array getKeys() 获取<p>Key 列表</p>
 * @method void setKeys(array $Keys) 设置<p>Key 列表</p>
 * @method string getServiceProviderId() 获取<p>BYOK ID(在自定义模型时在部署网络后必须填写)</p>
 * @method void setServiceProviderId(string $ServiceProviderId) 设置<p>BYOK ID(在自定义模型时在部署网络后必须填写)</p>
 * @method string getServiceProviderName() 获取<p>服务供应商(创建BYOK自定义名称)。</p>
 * @method void setServiceProviderName(string $ServiceProviderName) 设置<p>服务供应商(创建BYOK自定义名称)。</p>
 * @method string getProtocol() 获取<p>模型协议</p>
 * @method void setProtocol(string $Protocol) 设置<p>模型协议</p>
 * @method string getApiBase() 获取<p>API Base URL</p>
 * @method void setApiBase(string $ApiBase) 设置<p>API Base URL</p>
 * @method array getApiBases() 获取<p>多协议 Api Base URL</p>
 * @method void setApiBases(array $ApiBases) 设置<p>多协议 Api Base URL</p>
 * @method string getVpcId() 获取<p>VPC ID</p>
 * @method void setVpcId(string $VpcId) 设置<p>VPC ID</p>
 * @method string getSubnetId() 获取<p>子网 ID</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>子网 ID</p>
 * @method string getHostHeader() 获取<p>转发请求时添加的Host请求头</p>
 * @method void setHostHeader(string $HostHeader) 设置<p>转发请求时添加的Host请求头</p>
 * @method array getTags() 获取<p>标签信息</p>
 * @method void setTags(array $Tags) 设置<p>标签信息</p>
 * @method boolean getVerifySSL() 获取<p>是否校验服务提供商的SSL证书</p>
 * @method void setVerifySSL(boolean $VerifySSL) 设置<p>是否校验服务提供商的SSL证书</p>
 * @method ServiceProviderHealthCheckConfigInput getHealthCheckConfig() 获取<p>健康检查配置</p>
 * @method void setHealthCheckConfig(ServiceProviderHealthCheckConfigInput $HealthCheckConfig) 设置<p>健康检查配置</p>
 * @method string getCMRPrivateNetworkTunnelId() 获取<p>私网管道 ID</p>
 * @method void setCMRPrivateNetworkTunnelId(string $CMRPrivateNetworkTunnelId) 设置<p>私网管道 ID</p>
 * @method array getHealthCheckConfigs() 获取<p>健康检查配置</p>
 * @method void setHealthCheckConfigs(array $HealthCheckConfigs) 设置<p>健康检查配置</p>
 * @method string getCapability() 获取<p>模型输出模态</p><p>枚举值：</p><ul><li>chat： 文本</li><li>embedding： 向量</li><li>video： 视频</li><li>rerank： 重排序</li><li>realtime： 实时语音</li></ul><p>realtime 使用单端点接入，必须提供 ApiBase 和 EndpointPath；EndpointPath 以 / 开头且不超过 64 字符。不支持 ApiBases、InputModalities、HealthCheckMaxTokens 或 HealthCheckProtocol。</p>
 * @method void setCapability(string $Capability) 设置<p>模型输出模态</p><p>枚举值：</p><ul><li>chat： 文本</li><li>embedding： 向量</li><li>video： 视频</li><li>rerank： 重排序</li><li>realtime： 实时语音</li></ul><p>realtime 使用单端点接入，必须提供 ApiBase 和 EndpointPath；EndpointPath 以 / 开头且不超过 64 字符。不支持 ApiBases、InputModalities、HealthCheckMaxTokens 或 HealthCheckProtocol。</p>
 * @method string getEndpointPath() 获取<p>请求后缀</p>
 * @method void setEndpointPath(string $EndpointPath) 设置<p>请求后缀</p>
 * @method string getConnectionType() 获取<p>连接方式。可选值：Public（沿用原有接入方式）、IntranetAccess（内网接入 / Intranet Access）。内网接入当前仅适用于TokenHub按量服务，不支持Token Plan。内网地址及文本请求路径由平台确定，不传ApiBase、HostHeader、VerifySSL或私网管道参数。</p><p>不传默认Public。AccessType继续按原接入类型填写，内网接入使用PublicCustom；内网文本不传ApiBases或EndpointPath。IntranetAccess时必须同时传IntranetSite。</p>
 * @method void setConnectionType(string $ConnectionType) 设置<p>连接方式。可选值：Public（沿用原有接入方式）、IntranetAccess（内网接入 / Intranet Access）。内网接入当前仅适用于TokenHub按量服务，不支持Token Plan。内网地址及文本请求路径由平台确定，不传ApiBase、HostHeader、VerifySSL或私网管道参数。</p><p>不传默认Public。AccessType继续按原接入类型填写，内网接入使用PublicCustom；内网文本不传ApiBases或EndpointPath。IntranetAccess时必须同时传IntranetSite。</p>
 * @method string getIntranetSite() 获取<p>内网接入站点，用于标识用户选择的账号站点及地域。仅ConnectionType=IntranetAccess时必填；ConnectionType=Public时不允许传入。</p><p>支持中英文输入，取值须与下列文案之一完全一致（英文 / 中文等价）：</p><ul><li>Mainland Account (Guangzhou) - Pay-as-you-go / 国内站（广州）· 按量计费：国内站账号，广州地域</li><li>Mainland Account (Singapore) - Pay-as-you-go / 国内站（新加坡）· 按量计费：国内站账号，新加坡地域</li><li>International Account (Guangzhou) - Pay-as-you-go / 国际站（广州）· 按量计费：国际站账号，广州地域</li><li>International Account (Singapore) - Pay-as-you-go / 国际站（新加坡）· 按量计费：国际站账号，新加坡地域</li></ul><p>服务端将中英文输入统一映射为同一站点及地域，并据此确定内网目标；不再按主账号站点或模型路由实例地域推断。取值不在上述范围内，或该站点地域未配置内网目标时，返回InvalidParameter。</p>
 * @method void setIntranetSite(string $IntranetSite) 设置<p>内网接入站点，用于标识用户选择的账号站点及地域。仅ConnectionType=IntranetAccess时必填；ConnectionType=Public时不允许传入。</p><p>支持中英文输入，取值须与下列文案之一完全一致（英文 / 中文等价）：</p><ul><li>Mainland Account (Guangzhou) - Pay-as-you-go / 国内站（广州）· 按量计费：国内站账号，广州地域</li><li>Mainland Account (Singapore) - Pay-as-you-go / 国内站（新加坡）· 按量计费：国内站账号，新加坡地域</li><li>International Account (Guangzhou) - Pay-as-you-go / 国际站（广州）· 按量计费：国际站账号，广州地域</li><li>International Account (Singapore) - Pay-as-you-go / 国际站（新加坡）· 按量计费：国际站账号，新加坡地域</li></ul><p>服务端将中英文输入统一映射为同一站点及地域，并据此确定内网目标；不再按主账号站点或模型路由实例地域推断。取值不在上述范围内，或该站点地域未配置内网目标时，返回InvalidParameter。</p>
 */
class CreateModelRequest extends AbstractModel
{
    /**
     * @var string <p>接入类型：PublicBYOK/PublicCustom/PrivateCustom</p>
     */
    public $AccessType;

    /**
     * @var string <p>模型提供商</p>
     */
    public $ModelProvider;

    /**
     * @var array <p>通用模型标识列表</p>
     */
    public $ModelIds;

    /**
     * @var array <p>Key 列表</p>
     */
    public $Keys;

    /**
     * @var string <p>BYOK ID(在自定义模型时在部署网络后必须填写)</p>
     */
    public $ServiceProviderId;

    /**
     * @var string <p>服务供应商(创建BYOK自定义名称)。</p>
     */
    public $ServiceProviderName;

    /**
     * @var string <p>模型协议</p>
     */
    public $Protocol;

    /**
     * @var string <p>API Base URL</p>
     */
    public $ApiBase;

    /**
     * @var array <p>多协议 Api Base URL</p>
     */
    public $ApiBases;

    /**
     * @var string <p>VPC ID</p>
     */
    public $VpcId;

    /**
     * @var string <p>子网 ID</p>
     */
    public $SubnetId;

    /**
     * @var string <p>转发请求时添加的Host请求头</p>
     */
    public $HostHeader;

    /**
     * @var array <p>标签信息</p>
     */
    public $Tags;

    /**
     * @var boolean <p>是否校验服务提供商的SSL证书</p>
     */
    public $VerifySSL;

    /**
     * @var ServiceProviderHealthCheckConfigInput <p>健康检查配置</p>
     */
    public $HealthCheckConfig;

    /**
     * @var string <p>私网管道 ID</p>
     */
    public $CMRPrivateNetworkTunnelId;

    /**
     * @var array <p>健康检查配置</p>
     */
    public $HealthCheckConfigs;

    /**
     * @var string <p>模型输出模态</p><p>枚举值：</p><ul><li>chat： 文本</li><li>embedding： 向量</li><li>video： 视频</li><li>rerank： 重排序</li><li>realtime： 实时语音</li></ul><p>realtime 使用单端点接入，必须提供 ApiBase 和 EndpointPath；EndpointPath 以 / 开头且不超过 64 字符。不支持 ApiBases、InputModalities、HealthCheckMaxTokens 或 HealthCheckProtocol。</p>
     */
    public $Capability;

    /**
     * @var string <p>请求后缀</p>
     */
    public $EndpointPath;

    /**
     * @var string <p>连接方式。可选值：Public（沿用原有接入方式）、IntranetAccess（内网接入 / Intranet Access）。内网接入当前仅适用于TokenHub按量服务，不支持Token Plan。内网地址及文本请求路径由平台确定，不传ApiBase、HostHeader、VerifySSL或私网管道参数。</p><p>不传默认Public。AccessType继续按原接入类型填写，内网接入使用PublicCustom；内网文本不传ApiBases或EndpointPath。IntranetAccess时必须同时传IntranetSite。</p>
     */
    public $ConnectionType;

    /**
     * @var string <p>内网接入站点，用于标识用户选择的账号站点及地域。仅ConnectionType=IntranetAccess时必填；ConnectionType=Public时不允许传入。</p><p>支持中英文输入，取值须与下列文案之一完全一致（英文 / 中文等价）：</p><ul><li>Mainland Account (Guangzhou) - Pay-as-you-go / 国内站（广州）· 按量计费：国内站账号，广州地域</li><li>Mainland Account (Singapore) - Pay-as-you-go / 国内站（新加坡）· 按量计费：国内站账号，新加坡地域</li><li>International Account (Guangzhou) - Pay-as-you-go / 国际站（广州）· 按量计费：国际站账号，广州地域</li><li>International Account (Singapore) - Pay-as-you-go / 国际站（新加坡）· 按量计费：国际站账号，新加坡地域</li></ul><p>服务端将中英文输入统一映射为同一站点及地域，并据此确定内网目标；不再按主账号站点或模型路由实例地域推断。取值不在上述范围内，或该站点地域未配置内网目标时，返回InvalidParameter。</p>
     */
    public $IntranetSite;

    /**
     * @param string $AccessType <p>接入类型：PublicBYOK/PublicCustom/PrivateCustom</p>
     * @param string $ModelProvider <p>模型提供商</p>
     * @param array $ModelIds <p>通用模型标识列表</p>
     * @param array $Keys <p>Key 列表</p>
     * @param string $ServiceProviderId <p>BYOK ID(在自定义模型时在部署网络后必须填写)</p>
     * @param string $ServiceProviderName <p>服务供应商(创建BYOK自定义名称)。</p>
     * @param string $Protocol <p>模型协议</p>
     * @param string $ApiBase <p>API Base URL</p>
     * @param array $ApiBases <p>多协议 Api Base URL</p>
     * @param string $VpcId <p>VPC ID</p>
     * @param string $SubnetId <p>子网 ID</p>
     * @param string $HostHeader <p>转发请求时添加的Host请求头</p>
     * @param array $Tags <p>标签信息</p>
     * @param boolean $VerifySSL <p>是否校验服务提供商的SSL证书</p>
     * @param ServiceProviderHealthCheckConfigInput $HealthCheckConfig <p>健康检查配置</p>
     * @param string $CMRPrivateNetworkTunnelId <p>私网管道 ID</p>
     * @param array $HealthCheckConfigs <p>健康检查配置</p>
     * @param string $Capability <p>模型输出模态</p><p>枚举值：</p><ul><li>chat： 文本</li><li>embedding： 向量</li><li>video： 视频</li><li>rerank： 重排序</li><li>realtime： 实时语音</li></ul><p>realtime 使用单端点接入，必须提供 ApiBase 和 EndpointPath；EndpointPath 以 / 开头且不超过 64 字符。不支持 ApiBases、InputModalities、HealthCheckMaxTokens 或 HealthCheckProtocol。</p>
     * @param string $EndpointPath <p>请求后缀</p>
     * @param string $ConnectionType <p>连接方式。可选值：Public（沿用原有接入方式）、IntranetAccess（内网接入 / Intranet Access）。内网接入当前仅适用于TokenHub按量服务，不支持Token Plan。内网地址及文本请求路径由平台确定，不传ApiBase、HostHeader、VerifySSL或私网管道参数。</p><p>不传默认Public。AccessType继续按原接入类型填写，内网接入使用PublicCustom；内网文本不传ApiBases或EndpointPath。IntranetAccess时必须同时传IntranetSite。</p>
     * @param string $IntranetSite <p>内网接入站点，用于标识用户选择的账号站点及地域。仅ConnectionType=IntranetAccess时必填；ConnectionType=Public时不允许传入。</p><p>支持中英文输入，取值须与下列文案之一完全一致（英文 / 中文等价）：</p><ul><li>Mainland Account (Guangzhou) - Pay-as-you-go / 国内站（广州）· 按量计费：国内站账号，广州地域</li><li>Mainland Account (Singapore) - Pay-as-you-go / 国内站（新加坡）· 按量计费：国内站账号，新加坡地域</li><li>International Account (Guangzhou) - Pay-as-you-go / 国际站（广州）· 按量计费：国际站账号，广州地域</li><li>International Account (Singapore) - Pay-as-you-go / 国际站（新加坡）· 按量计费：国际站账号，新加坡地域</li></ul><p>服务端将中英文输入统一映射为同一站点及地域，并据此确定内网目标；不再按主账号站点或模型路由实例地域推断。取值不在上述范围内，或该站点地域未配置内网目标时，返回InvalidParameter。</p>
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
        if (array_key_exists("AccessType",$param) and $param["AccessType"] !== null) {
            $this->AccessType = $param["AccessType"];
        }

        if (array_key_exists("ModelProvider",$param) and $param["ModelProvider"] !== null) {
            $this->ModelProvider = $param["ModelProvider"];
        }

        if (array_key_exists("ModelIds",$param) and $param["ModelIds"] !== null) {
            $this->ModelIds = [];
            foreach ($param["ModelIds"] as $key => $value){
                $obj = new ModelItem();
                $obj->deserialize($value);
                array_push($this->ModelIds, $obj);
            }
        }

        if (array_key_exists("Keys",$param) and $param["Keys"] !== null) {
            $this->Keys = [];
            foreach ($param["Keys"] as $key => $value){
                $obj = new KeyItem();
                $obj->deserialize($value);
                array_push($this->Keys, $obj);
            }
        }

        if (array_key_exists("ServiceProviderId",$param) and $param["ServiceProviderId"] !== null) {
            $this->ServiceProviderId = $param["ServiceProviderId"];
        }

        if (array_key_exists("ServiceProviderName",$param) and $param["ServiceProviderName"] !== null) {
            $this->ServiceProviderName = $param["ServiceProviderName"];
        }

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }

        if (array_key_exists("ApiBase",$param) and $param["ApiBase"] !== null) {
            $this->ApiBase = $param["ApiBase"];
        }

        if (array_key_exists("ApiBases",$param) and $param["ApiBases"] !== null) {
            $this->ApiBases = [];
            foreach ($param["ApiBases"] as $key => $value){
                $obj = new ApiBaseItem();
                $obj->deserialize($value);
                array_push($this->ApiBases, $obj);
            }
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("HostHeader",$param) and $param["HostHeader"] !== null) {
            $this->HostHeader = $param["HostHeader"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new TagInfo();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("VerifySSL",$param) and $param["VerifySSL"] !== null) {
            $this->VerifySSL = $param["VerifySSL"];
        }

        if (array_key_exists("HealthCheckConfig",$param) and $param["HealthCheckConfig"] !== null) {
            $this->HealthCheckConfig = new ServiceProviderHealthCheckConfigInput();
            $this->HealthCheckConfig->deserialize($param["HealthCheckConfig"]);
        }

        if (array_key_exists("CMRPrivateNetworkTunnelId",$param) and $param["CMRPrivateNetworkTunnelId"] !== null) {
            $this->CMRPrivateNetworkTunnelId = $param["CMRPrivateNetworkTunnelId"];
        }

        if (array_key_exists("HealthCheckConfigs",$param) and $param["HealthCheckConfigs"] !== null) {
            $this->HealthCheckConfigs = [];
            foreach ($param["HealthCheckConfigs"] as $key => $value){
                $obj = new ServiceProviderHealthCheckConfigItemInput();
                $obj->deserialize($value);
                array_push($this->HealthCheckConfigs, $obj);
            }
        }

        if (array_key_exists("Capability",$param) and $param["Capability"] !== null) {
            $this->Capability = $param["Capability"];
        }

        if (array_key_exists("EndpointPath",$param) and $param["EndpointPath"] !== null) {
            $this->EndpointPath = $param["EndpointPath"];
        }

        if (array_key_exists("ConnectionType",$param) and $param["ConnectionType"] !== null) {
            $this->ConnectionType = $param["ConnectionType"];
        }

        if (array_key_exists("IntranetSite",$param) and $param["IntranetSite"] !== null) {
            $this->IntranetSite = $param["IntranetSite"];
        }
    }
}
