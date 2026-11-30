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
 * TestServiceProviderConnection请求参数结构体
 *
 * @method array getModels() 获取<p>需要探测的模型列表</p><p>入参限制：上限为20个模型</p>
 * @method void setModels(array $Models) 设置<p>需要探测的模型列表</p><p>入参限制：上限为20个模型</p>
 * @method string getProviderKey() 获取<p>需要探测的Key</p>
 * @method void setProviderKey(string $ProviderKey) 设置<p>需要探测的Key</p>
 * @method string getProviderKeyId() 获取<p>需要探测的KeyId，和ProviderKey二者传一个即可</p>
 * @method void setProviderKeyId(string $ProviderKeyId) 设置<p>需要探测的KeyId，和ProviderKey二者传一个即可</p>
 * @method string getAccessType() 获取<p>BYOK类型，当ProviderKey存在时必传</p>
 * @method void setAccessType(string $AccessType) 设置<p>BYOK类型，当ProviderKey存在时必传</p>
 * @method string getModelProvider() 获取<p>模型的厂商</p>
 * @method void setModelProvider(string $ModelProvider) 设置<p>模型的厂商</p>
 * @method string getModelProtocol() 获取<p>模型厂商协议，当ProviderKey存在时必传</p>
 * @method void setModelProtocol(string $ModelProtocol) 设置<p>模型厂商协议，当ProviderKey存在时必传</p>
 * @method string getApiBase() 获取<p>BYOK类型，当AccessType为PublicCustom时生效</p><p>ConnectionType为IntranetAccess时不传，由平台确定内网地址。</p>
 * @method void setApiBase(string $ApiBase) 设置<p>BYOK类型，当AccessType为PublicCustom时生效</p><p>ConnectionType为IntranetAccess时不传，由平台确定内网地址。</p>
 * @method string getHostHeader() 获取<p>请求携带的Host头部，当AccessType为PrivateCustom时生效</p>
 * @method void setHostHeader(string $HostHeader) 设置<p>请求携带的Host头部，当AccessType为PrivateCustom时生效</p>
 * @method string getServiceProviderId() 获取<p>BYOK的ID，当AccessType为PrivateCustom时生效</p>
 * @method void setServiceProviderId(string $ServiceProviderId) 设置<p>BYOK的ID，当AccessType为PrivateCustom时生效</p>
 * @method boolean getVerifySSL() 获取<p>是否校验服务提供商的SSL证书</p><p>默认值：AccessType取值为：</p><ul><li>PublicBYOK时，该参数无效；</li><li>PublicCustom时，该参数默认为true；</li><li>PrivateCustom时，该参数默认为false；</li></ul>
 * @method void setVerifySSL(boolean $VerifySSL) 设置<p>是否校验服务提供商的SSL证书</p><p>默认值：AccessType取值为：</p><ul><li>PublicBYOK时，该参数无效；</li><li>PublicCustom时，该参数默认为true；</li><li>PrivateCustom时，该参数默认为false；</li></ul>
 * @method string getHealthCheckProtocol() 获取<p>健康检查协议</p><p>枚举值：</p><ul><li>chat： 表示/chat/completion协议</li><li>messages： 表示/v1/messages协议</li><li>responses： 表示/responses协议</li></ul>
 * @method void setHealthCheckProtocol(string $HealthCheckProtocol) 设置<p>健康检查协议</p><p>枚举值：</p><ul><li>chat： 表示/chat/completion协议</li><li>messages： 表示/v1/messages协议</li><li>responses： 表示/responses协议</li></ul>
 * @method string getCMRPrivateNetworkTunnelId() 获取<p>    CMR 私网管道ID </p>
 * @method void setCMRPrivateNetworkTunnelId(string $CMRPrivateNetworkTunnelId) 设置<p>    CMR 私网管道ID </p>
 * @method string getCapability() 获取<p>对应模型的能力</p><p>枚举值：</p><ul><li>chat： 生文能力</li><li>embedding： 向量能力</li><li>rerank： 重排序能力</li><li>video： 生视频能力</li><li>realtime： 实时语音能力</li></ul><p>realtime 使用 ApiBase 与 EndpointPath 单端点配置，EndpointPath 必填，不支持 HealthCheckProtocol。默认采用 Model 健康检查，也可采用 Service 方式。</p>
 * @method void setCapability(string $Capability) 设置<p>对应模型的能力</p><p>枚举值：</p><ul><li>chat： 生文能力</li><li>embedding： 向量能力</li><li>rerank： 重排序能力</li><li>video： 生视频能力</li><li>realtime： 实时语音能力</li></ul><p>realtime 使用 ApiBase 与 EndpointPath 单端点配置，EndpointPath 必填，不支持 HealthCheckProtocol。默认采用 Model 健康检查，也可采用 Service 方式。</p>
 * @method string getEndpointPath() 获取<p>端点路径</p>
 * @method void setEndpointPath(string $EndpointPath) 设置<p>端点路径</p>
 * @method string getHealthCheckMethod() 获取<p>健康检查方式</p><p>枚举值：</p><ul><li>Service： 探测服务可用性</li><li>Model： 探测模型可用性</li></ul>
 * @method void setHealthCheckMethod(string $HealthCheckMethod) 设置<p>健康检查方式</p><p>枚举值：</p><ul><li>Service： 探测服务可用性</li><li>Model： 探测模型可用性</li></ul>
 * @method string getHealthCheckPath() 获取<p>健康检查路径。仅HealthCheckMethod为Service时生效。</p>
 * @method void setHealthCheckPath(string $HealthCheckPath) 设置<p>健康检查路径。仅HealthCheckMethod为Service时生效。</p>
 * @method string getConnectionType() 获取<p>连接方式。可选值：Public（沿用原有接入方式）、IntranetAccess（内网接入 / Intranet Access）。内网接入当前仅适用于TokenHub按量服务，不支持Token Plan。内网地址及文本请求路径由平台确定，不传ApiBase、HostHeader、VerifySSL或私网管道参数。</p><p>通过ProviderKeyId读取已有接入时，不传则使用已保存的连接方式，显式传入必须与实例一致；其他情况不传默认Public。创建前内网测试须提供ModelProvider=tokenhub、ModelProtocol=tokenhub、ProviderKey、Models及IntranetSite；文本协议通过已有HealthCheckProtocol选择，无需填写EndpointPath。Service探测路径由平台确定，无需填写HealthCheckPath。</p>
 * @method void setConnectionType(string $ConnectionType) 设置<p>连接方式。可选值：Public（沿用原有接入方式）、IntranetAccess（内网接入 / Intranet Access）。内网接入当前仅适用于TokenHub按量服务，不支持Token Plan。内网地址及文本请求路径由平台确定，不传ApiBase、HostHeader、VerifySSL或私网管道参数。</p><p>通过ProviderKeyId读取已有接入时，不传则使用已保存的连接方式，显式传入必须与实例一致；其他情况不传默认Public。创建前内网测试须提供ModelProvider=tokenhub、ModelProtocol=tokenhub、ProviderKey、Models及IntranetSite；文本协议通过已有HealthCheckProtocol选择，无需填写EndpointPath。Service探测路径由平台确定，无需填写HealthCheckPath。</p>
 * @method string getIntranetSite() 获取<p>内网接入站点，标识用户选择的账号站点及地域，取值与CreateModel的IntranetSite一致。仅ConnectionType=IntranetAccess时有效；Public时不允许传入。</p><p>支持中英文输入，取值须与下列文案之一完全一致（英文 / 中文等价）：</p><ul><li>Mainland Account (Guangzhou) - Pay-as-you-go / 国内站（广州）· 按量计费：国内站账号，广州地域</li><li>Mainland Account (Singapore) - Pay-as-you-go / 国内站（新加坡）· 按量计费：国内站账号，新加坡地域</li><li>International Account (Guangzhou) - Pay-as-you-go / 国际站（广州）· 按量计费：国际站账号，广州地域</li><li>International Account (Singapore) - Pay-as-you-go / 国际站（新加坡）· 按量计费：国际站账号，新加坡地域</li></ul><p>创建前测试/查询内网时必填，服务端按该站点地域确定内网目标，不再按主账号站点及公共参数Region推断，以保证测试目标与CreateModel最终创建的目标一致。通过ServiceProviderId或ProviderKeyId读取已有内网接入时可不传，使用实例已保存的站点；显式传入必须与实例一致。取值不在上述范围内或该站点地域未配置内网目标时返回InvalidParameter。</p>
 * @method void setIntranetSite(string $IntranetSite) 设置<p>内网接入站点，标识用户选择的账号站点及地域，取值与CreateModel的IntranetSite一致。仅ConnectionType=IntranetAccess时有效；Public时不允许传入。</p><p>支持中英文输入，取值须与下列文案之一完全一致（英文 / 中文等价）：</p><ul><li>Mainland Account (Guangzhou) - Pay-as-you-go / 国内站（广州）· 按量计费：国内站账号，广州地域</li><li>Mainland Account (Singapore) - Pay-as-you-go / 国内站（新加坡）· 按量计费：国内站账号，新加坡地域</li><li>International Account (Guangzhou) - Pay-as-you-go / 国际站（广州）· 按量计费：国际站账号，广州地域</li><li>International Account (Singapore) - Pay-as-you-go / 国际站（新加坡）· 按量计费：国际站账号，新加坡地域</li></ul><p>创建前测试/查询内网时必填，服务端按该站点地域确定内网目标，不再按主账号站点及公共参数Region推断，以保证测试目标与CreateModel最终创建的目标一致。通过ServiceProviderId或ProviderKeyId读取已有内网接入时可不传，使用实例已保存的站点；显式传入必须与实例一致。取值不在上述范围内或该站点地域未配置内网目标时返回InvalidParameter。</p>
 */
class TestServiceProviderConnectionRequest extends AbstractModel
{
    /**
     * @var array <p>需要探测的模型列表</p><p>入参限制：上限为20个模型</p>
     */
    public $Models;

    /**
     * @var string <p>需要探测的Key</p>
     */
    public $ProviderKey;

    /**
     * @var string <p>需要探测的KeyId，和ProviderKey二者传一个即可</p>
     */
    public $ProviderKeyId;

    /**
     * @var string <p>BYOK类型，当ProviderKey存在时必传</p>
     */
    public $AccessType;

    /**
     * @var string <p>模型的厂商</p>
     */
    public $ModelProvider;

    /**
     * @var string <p>模型厂商协议，当ProviderKey存在时必传</p>
     */
    public $ModelProtocol;

    /**
     * @var string <p>BYOK类型，当AccessType为PublicCustom时生效</p><p>ConnectionType为IntranetAccess时不传，由平台确定内网地址。</p>
     */
    public $ApiBase;

    /**
     * @var string <p>请求携带的Host头部，当AccessType为PrivateCustom时生效</p>
     */
    public $HostHeader;

    /**
     * @var string <p>BYOK的ID，当AccessType为PrivateCustom时生效</p>
     */
    public $ServiceProviderId;

    /**
     * @var boolean <p>是否校验服务提供商的SSL证书</p><p>默认值：AccessType取值为：</p><ul><li>PublicBYOK时，该参数无效；</li><li>PublicCustom时，该参数默认为true；</li><li>PrivateCustom时，该参数默认为false；</li></ul>
     */
    public $VerifySSL;

    /**
     * @var string <p>健康检查协议</p><p>枚举值：</p><ul><li>chat： 表示/chat/completion协议</li><li>messages： 表示/v1/messages协议</li><li>responses： 表示/responses协议</li></ul>
     */
    public $HealthCheckProtocol;

    /**
     * @var string <p>    CMR 私网管道ID </p>
     */
    public $CMRPrivateNetworkTunnelId;

    /**
     * @var string <p>对应模型的能力</p><p>枚举值：</p><ul><li>chat： 生文能力</li><li>embedding： 向量能力</li><li>rerank： 重排序能力</li><li>video： 生视频能力</li><li>realtime： 实时语音能力</li></ul><p>realtime 使用 ApiBase 与 EndpointPath 单端点配置，EndpointPath 必填，不支持 HealthCheckProtocol。默认采用 Model 健康检查，也可采用 Service 方式。</p>
     */
    public $Capability;

    /**
     * @var string <p>端点路径</p>
     */
    public $EndpointPath;

    /**
     * @var string <p>健康检查方式</p><p>枚举值：</p><ul><li>Service： 探测服务可用性</li><li>Model： 探测模型可用性</li></ul>
     */
    public $HealthCheckMethod;

    /**
     * @var string <p>健康检查路径。仅HealthCheckMethod为Service时生效。</p>
     */
    public $HealthCheckPath;

    /**
     * @var string <p>连接方式。可选值：Public（沿用原有接入方式）、IntranetAccess（内网接入 / Intranet Access）。内网接入当前仅适用于TokenHub按量服务，不支持Token Plan。内网地址及文本请求路径由平台确定，不传ApiBase、HostHeader、VerifySSL或私网管道参数。</p><p>通过ProviderKeyId读取已有接入时，不传则使用已保存的连接方式，显式传入必须与实例一致；其他情况不传默认Public。创建前内网测试须提供ModelProvider=tokenhub、ModelProtocol=tokenhub、ProviderKey、Models及IntranetSite；文本协议通过已有HealthCheckProtocol选择，无需填写EndpointPath。Service探测路径由平台确定，无需填写HealthCheckPath。</p>
     */
    public $ConnectionType;

    /**
     * @var string <p>内网接入站点，标识用户选择的账号站点及地域，取值与CreateModel的IntranetSite一致。仅ConnectionType=IntranetAccess时有效；Public时不允许传入。</p><p>支持中英文输入，取值须与下列文案之一完全一致（英文 / 中文等价）：</p><ul><li>Mainland Account (Guangzhou) - Pay-as-you-go / 国内站（广州）· 按量计费：国内站账号，广州地域</li><li>Mainland Account (Singapore) - Pay-as-you-go / 国内站（新加坡）· 按量计费：国内站账号，新加坡地域</li><li>International Account (Guangzhou) - Pay-as-you-go / 国际站（广州）· 按量计费：国际站账号，广州地域</li><li>International Account (Singapore) - Pay-as-you-go / 国际站（新加坡）· 按量计费：国际站账号，新加坡地域</li></ul><p>创建前测试/查询内网时必填，服务端按该站点地域确定内网目标，不再按主账号站点及公共参数Region推断，以保证测试目标与CreateModel最终创建的目标一致。通过ServiceProviderId或ProviderKeyId读取已有内网接入时可不传，使用实例已保存的站点；显式传入必须与实例一致。取值不在上述范围内或该站点地域未配置内网目标时返回InvalidParameter。</p>
     */
    public $IntranetSite;

    /**
     * @param array $Models <p>需要探测的模型列表</p><p>入参限制：上限为20个模型</p>
     * @param string $ProviderKey <p>需要探测的Key</p>
     * @param string $ProviderKeyId <p>需要探测的KeyId，和ProviderKey二者传一个即可</p>
     * @param string $AccessType <p>BYOK类型，当ProviderKey存在时必传</p>
     * @param string $ModelProvider <p>模型的厂商</p>
     * @param string $ModelProtocol <p>模型厂商协议，当ProviderKey存在时必传</p>
     * @param string $ApiBase <p>BYOK类型，当AccessType为PublicCustom时生效</p><p>ConnectionType为IntranetAccess时不传，由平台确定内网地址。</p>
     * @param string $HostHeader <p>请求携带的Host头部，当AccessType为PrivateCustom时生效</p>
     * @param string $ServiceProviderId <p>BYOK的ID，当AccessType为PrivateCustom时生效</p>
     * @param boolean $VerifySSL <p>是否校验服务提供商的SSL证书</p><p>默认值：AccessType取值为：</p><ul><li>PublicBYOK时，该参数无效；</li><li>PublicCustom时，该参数默认为true；</li><li>PrivateCustom时，该参数默认为false；</li></ul>
     * @param string $HealthCheckProtocol <p>健康检查协议</p><p>枚举值：</p><ul><li>chat： 表示/chat/completion协议</li><li>messages： 表示/v1/messages协议</li><li>responses： 表示/responses协议</li></ul>
     * @param string $CMRPrivateNetworkTunnelId <p>    CMR 私网管道ID </p>
     * @param string $Capability <p>对应模型的能力</p><p>枚举值：</p><ul><li>chat： 生文能力</li><li>embedding： 向量能力</li><li>rerank： 重排序能力</li><li>video： 生视频能力</li><li>realtime： 实时语音能力</li></ul><p>realtime 使用 ApiBase 与 EndpointPath 单端点配置，EndpointPath 必填，不支持 HealthCheckProtocol。默认采用 Model 健康检查，也可采用 Service 方式。</p>
     * @param string $EndpointPath <p>端点路径</p>
     * @param string $HealthCheckMethod <p>健康检查方式</p><p>枚举值：</p><ul><li>Service： 探测服务可用性</li><li>Model： 探测模型可用性</li></ul>
     * @param string $HealthCheckPath <p>健康检查路径。仅HealthCheckMethod为Service时生效。</p>
     * @param string $ConnectionType <p>连接方式。可选值：Public（沿用原有接入方式）、IntranetAccess（内网接入 / Intranet Access）。内网接入当前仅适用于TokenHub按量服务，不支持Token Plan。内网地址及文本请求路径由平台确定，不传ApiBase、HostHeader、VerifySSL或私网管道参数。</p><p>通过ProviderKeyId读取已有接入时，不传则使用已保存的连接方式，显式传入必须与实例一致；其他情况不传默认Public。创建前内网测试须提供ModelProvider=tokenhub、ModelProtocol=tokenhub、ProviderKey、Models及IntranetSite；文本协议通过已有HealthCheckProtocol选择，无需填写EndpointPath。Service探测路径由平台确定，无需填写HealthCheckPath。</p>
     * @param string $IntranetSite <p>内网接入站点，标识用户选择的账号站点及地域，取值与CreateModel的IntranetSite一致。仅ConnectionType=IntranetAccess时有效；Public时不允许传入。</p><p>支持中英文输入，取值须与下列文案之一完全一致（英文 / 中文等价）：</p><ul><li>Mainland Account (Guangzhou) - Pay-as-you-go / 国内站（广州）· 按量计费：国内站账号，广州地域</li><li>Mainland Account (Singapore) - Pay-as-you-go / 国内站（新加坡）· 按量计费：国内站账号，新加坡地域</li><li>International Account (Guangzhou) - Pay-as-you-go / 国际站（广州）· 按量计费：国际站账号，广州地域</li><li>International Account (Singapore) - Pay-as-you-go / 国际站（新加坡）· 按量计费：国际站账号，新加坡地域</li></ul><p>创建前测试/查询内网时必填，服务端按该站点地域确定内网目标，不再按主账号站点及公共参数Region推断，以保证测试目标与CreateModel最终创建的目标一致。通过ServiceProviderId或ProviderKeyId读取已有内网接入时可不传，使用实例已保存的站点；显式传入必须与实例一致。取值不在上述范围内或该站点地域未配置内网目标时返回InvalidParameter。</p>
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
        if (array_key_exists("Models",$param) and $param["Models"] !== null) {
            $this->Models = $param["Models"];
        }

        if (array_key_exists("ProviderKey",$param) and $param["ProviderKey"] !== null) {
            $this->ProviderKey = $param["ProviderKey"];
        }

        if (array_key_exists("ProviderKeyId",$param) and $param["ProviderKeyId"] !== null) {
            $this->ProviderKeyId = $param["ProviderKeyId"];
        }

        if (array_key_exists("AccessType",$param) and $param["AccessType"] !== null) {
            $this->AccessType = $param["AccessType"];
        }

        if (array_key_exists("ModelProvider",$param) and $param["ModelProvider"] !== null) {
            $this->ModelProvider = $param["ModelProvider"];
        }

        if (array_key_exists("ModelProtocol",$param) and $param["ModelProtocol"] !== null) {
            $this->ModelProtocol = $param["ModelProtocol"];
        }

        if (array_key_exists("ApiBase",$param) and $param["ApiBase"] !== null) {
            $this->ApiBase = $param["ApiBase"];
        }

        if (array_key_exists("HostHeader",$param) and $param["HostHeader"] !== null) {
            $this->HostHeader = $param["HostHeader"];
        }

        if (array_key_exists("ServiceProviderId",$param) and $param["ServiceProviderId"] !== null) {
            $this->ServiceProviderId = $param["ServiceProviderId"];
        }

        if (array_key_exists("VerifySSL",$param) and $param["VerifySSL"] !== null) {
            $this->VerifySSL = $param["VerifySSL"];
        }

        if (array_key_exists("HealthCheckProtocol",$param) and $param["HealthCheckProtocol"] !== null) {
            $this->HealthCheckProtocol = $param["HealthCheckProtocol"];
        }

        if (array_key_exists("CMRPrivateNetworkTunnelId",$param) and $param["CMRPrivateNetworkTunnelId"] !== null) {
            $this->CMRPrivateNetworkTunnelId = $param["CMRPrivateNetworkTunnelId"];
        }

        if (array_key_exists("Capability",$param) and $param["Capability"] !== null) {
            $this->Capability = $param["Capability"];
        }

        if (array_key_exists("EndpointPath",$param) and $param["EndpointPath"] !== null) {
            $this->EndpointPath = $param["EndpointPath"];
        }

        if (array_key_exists("HealthCheckMethod",$param) and $param["HealthCheckMethod"] !== null) {
            $this->HealthCheckMethod = $param["HealthCheckMethod"];
        }

        if (array_key_exists("HealthCheckPath",$param) and $param["HealthCheckPath"] !== null) {
            $this->HealthCheckPath = $param["HealthCheckPath"];
        }

        if (array_key_exists("ConnectionType",$param) and $param["ConnectionType"] !== null) {
            $this->ConnectionType = $param["ConnectionType"];
        }

        if (array_key_exists("IntranetSite",$param) and $param["IntranetSite"] !== null) {
            $this->IntranetSite = $param["IntranetSite"];
        }
    }
}
