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
 * DescribeUpperModels请求参数结构体
 *
 * @method string getAccessType() 获取<p>接入类型：PublicBYOK/PublicCustom/PrivateCustom</p>
 * @method void setAccessType(string $AccessType) 设置<p>接入类型：PublicBYOK/PublicCustom/PrivateCustom</p>
 * @method string getApiBase() 获取<p>上游 Provider API 地址</p><p>示例：https://api.moonshot.cn</p>
 * @method void setApiBase(string $ApiBase) 设置<p>上游 Provider API 地址</p><p>示例：https://api.moonshot.cn</p>
 * @method string getApiKey() 获取<p>上游 Provider API Key</p><p>用于鉴权访问上游模型列表接口</p>
 * @method void setApiKey(string $ApiKey) 设置<p>上游 Provider API Key</p><p>用于鉴权访问上游模型列表接口</p>
 * @method string getHostHeader() 获取<p>自定义 Host Header，可选</p><p>仅 VPC 内网场景需要，用于指定请求的 Host 头</p>
 * @method void setHostHeader(string $HostHeader) 设置<p>自定义 Host Header，可选</p><p>仅 VPC 内网场景需要，用于指定请求的 Host 头</p>
 * @method string getKeyId() 获取<p>Key Id 配合ServiceProviderId一同输入，不指定则默认选用最近创建的Key</p>
 * @method void setKeyId(string $KeyId) 设置<p>Key Id 配合ServiceProviderId一同输入，不指定则默认选用最近创建的Key</p>
 * @method string getModelPath() 获取<p>模型列表端点路径，可选</p><p>默认值：/v1/models</p>
 * @method void setModelPath(string $ModelPath) 设置<p>模型列表端点路径，可选</p><p>默认值：/v1/models</p>
 * @method string getModelProtocol() 获取<p>模型协议</p>
 * @method void setModelProtocol(string $ModelProtocol) 设置<p>模型协议</p>
 * @method string getModelProvider() 获取<p>模型提供商</p>
 * @method void setModelProvider(string $ModelProvider) 设置<p>模型提供商</p>
 * @method string getServiceProviderId() 获取<p>BYOK 业务 ID，可选</p><p>格式：byok-xxxxxxxx，预留参数</p>
 * @method void setServiceProviderId(string $ServiceProviderId) 设置<p>BYOK 业务 ID，可选</p><p>格式：byok-xxxxxxxx，预留参数</p>
 * @method string getCMRPrivateNetworkTunnelId() 获取<p>    CMR 私网管道ID </p>
 * @method void setCMRPrivateNetworkTunnelId(string $CMRPrivateNetworkTunnelId) 设置<p>    CMR 私网管道ID </p>
 * @method string getConnectionType() 获取<p>连接方式。可选值：Public（沿用原有接入方式）、IntranetAccess（内网接入 / Intranet Access）。内网接入当前仅适用于TokenHub按量服务，不支持Token Plan。内网地址及文本请求路径由平台确定，不传ApiBase、HostHeader、VerifySSL或私网管道参数。</p><p>通过ServiceProviderId读取已有接入时，不传则使用已保存的连接方式，显式传入必须与实例一致；其他情况不传默认Public。创建前查询内网模型时，须提供ModelProvider=tokenhub、ModelProtocol=tokenhub、ApiKey及IntranetSite。服务端根据IntranetSite选择的站点与地域确定目标，目录路径固定，无需提供ModelPath。</p>
 * @method void setConnectionType(string $ConnectionType) 设置<p>连接方式。可选值：Public（沿用原有接入方式）、IntranetAccess（内网接入 / Intranet Access）。内网接入当前仅适用于TokenHub按量服务，不支持Token Plan。内网地址及文本请求路径由平台确定，不传ApiBase、HostHeader、VerifySSL或私网管道参数。</p><p>通过ServiceProviderId读取已有接入时，不传则使用已保存的连接方式，显式传入必须与实例一致；其他情况不传默认Public。创建前查询内网模型时，须提供ModelProvider=tokenhub、ModelProtocol=tokenhub、ApiKey及IntranetSite。服务端根据IntranetSite选择的站点与地域确定目标，目录路径固定，无需提供ModelPath。</p>
 * @method string getIntranetSite() 获取<p>内网接入站点，标识用户选择的账号站点及地域，取值与CreateModel的IntranetSite一致。仅ConnectionType=IntranetAccess时有效；Public时不允许传入。</p><p>支持中英文输入，取值须与下列文案之一完全一致（英文 / 中文等价）：</p><ul><li>Mainland Account (Guangzhou) - Pay-as-you-go / 国内站（广州）· 按量计费：国内站账号，广州地域</li><li>Mainland Account (Singapore) - Pay-as-you-go / 国内站（新加坡）· 按量计费：国内站账号，新加坡地域</li><li>International Account (Guangzhou) - Pay-as-you-go / 国际站（广州）· 按量计费：国际站账号，广州地域</li><li>International Account (Singapore) - Pay-as-you-go / 国际站（新加坡）· 按量计费：国际站账号，新加坡地域</li></ul><p>创建前测试/查询内网时必填，服务端按该站点地域确定内网目标，不再按主账号站点及公共参数Region推断，以保证测试目标与CreateModel最终创建的目标一致。通过ServiceProviderId读取已有内网接入时可不传，使用实例已保存的站点；显式传入必须与实例一致。取值不在上述范围内或该站点地域未配置内网目标时返回InvalidParameter。</p>
 * @method void setIntranetSite(string $IntranetSite) 设置<p>内网接入站点，标识用户选择的账号站点及地域，取值与CreateModel的IntranetSite一致。仅ConnectionType=IntranetAccess时有效；Public时不允许传入。</p><p>支持中英文输入，取值须与下列文案之一完全一致（英文 / 中文等价）：</p><ul><li>Mainland Account (Guangzhou) - Pay-as-you-go / 国内站（广州）· 按量计费：国内站账号，广州地域</li><li>Mainland Account (Singapore) - Pay-as-you-go / 国内站（新加坡）· 按量计费：国内站账号，新加坡地域</li><li>International Account (Guangzhou) - Pay-as-you-go / 国际站（广州）· 按量计费：国际站账号，广州地域</li><li>International Account (Singapore) - Pay-as-you-go / 国际站（新加坡）· 按量计费：国际站账号，新加坡地域</li></ul><p>创建前测试/查询内网时必填，服务端按该站点地域确定内网目标，不再按主账号站点及公共参数Region推断，以保证测试目标与CreateModel最终创建的目标一致。通过ServiceProviderId读取已有内网接入时可不传，使用实例已保存的站点；显式传入必须与实例一致。取值不在上述范围内或该站点地域未配置内网目标时返回InvalidParameter。</p>
 */
class DescribeUpperModelsRequest extends AbstractModel
{
    /**
     * @var string <p>接入类型：PublicBYOK/PublicCustom/PrivateCustom</p>
     */
    public $AccessType;

    /**
     * @var string <p>上游 Provider API 地址</p><p>示例：https://api.moonshot.cn</p>
     */
    public $ApiBase;

    /**
     * @var string <p>上游 Provider API Key</p><p>用于鉴权访问上游模型列表接口</p>
     */
    public $ApiKey;

    /**
     * @var string <p>自定义 Host Header，可选</p><p>仅 VPC 内网场景需要，用于指定请求的 Host 头</p>
     */
    public $HostHeader;

    /**
     * @var string <p>Key Id 配合ServiceProviderId一同输入，不指定则默认选用最近创建的Key</p>
     */
    public $KeyId;

    /**
     * @var string <p>模型列表端点路径，可选</p><p>默认值：/v1/models</p>
     */
    public $ModelPath;

    /**
     * @var string <p>模型协议</p>
     */
    public $ModelProtocol;

    /**
     * @var string <p>模型提供商</p>
     */
    public $ModelProvider;

    /**
     * @var string <p>BYOK 业务 ID，可选</p><p>格式：byok-xxxxxxxx，预留参数</p>
     */
    public $ServiceProviderId;

    /**
     * @var string <p>    CMR 私网管道ID </p>
     */
    public $CMRPrivateNetworkTunnelId;

    /**
     * @var string <p>连接方式。可选值：Public（沿用原有接入方式）、IntranetAccess（内网接入 / Intranet Access）。内网接入当前仅适用于TokenHub按量服务，不支持Token Plan。内网地址及文本请求路径由平台确定，不传ApiBase、HostHeader、VerifySSL或私网管道参数。</p><p>通过ServiceProviderId读取已有接入时，不传则使用已保存的连接方式，显式传入必须与实例一致；其他情况不传默认Public。创建前查询内网模型时，须提供ModelProvider=tokenhub、ModelProtocol=tokenhub、ApiKey及IntranetSite。服务端根据IntranetSite选择的站点与地域确定目标，目录路径固定，无需提供ModelPath。</p>
     */
    public $ConnectionType;

    /**
     * @var string <p>内网接入站点，标识用户选择的账号站点及地域，取值与CreateModel的IntranetSite一致。仅ConnectionType=IntranetAccess时有效；Public时不允许传入。</p><p>支持中英文输入，取值须与下列文案之一完全一致（英文 / 中文等价）：</p><ul><li>Mainland Account (Guangzhou) - Pay-as-you-go / 国内站（广州）· 按量计费：国内站账号，广州地域</li><li>Mainland Account (Singapore) - Pay-as-you-go / 国内站（新加坡）· 按量计费：国内站账号，新加坡地域</li><li>International Account (Guangzhou) - Pay-as-you-go / 国际站（广州）· 按量计费：国际站账号，广州地域</li><li>International Account (Singapore) - Pay-as-you-go / 国际站（新加坡）· 按量计费：国际站账号，新加坡地域</li></ul><p>创建前测试/查询内网时必填，服务端按该站点地域确定内网目标，不再按主账号站点及公共参数Region推断，以保证测试目标与CreateModel最终创建的目标一致。通过ServiceProviderId读取已有内网接入时可不传，使用实例已保存的站点；显式传入必须与实例一致。取值不在上述范围内或该站点地域未配置内网目标时返回InvalidParameter。</p>
     */
    public $IntranetSite;

    /**
     * @param string $AccessType <p>接入类型：PublicBYOK/PublicCustom/PrivateCustom</p>
     * @param string $ApiBase <p>上游 Provider API 地址</p><p>示例：https://api.moonshot.cn</p>
     * @param string $ApiKey <p>上游 Provider API Key</p><p>用于鉴权访问上游模型列表接口</p>
     * @param string $HostHeader <p>自定义 Host Header，可选</p><p>仅 VPC 内网场景需要，用于指定请求的 Host 头</p>
     * @param string $KeyId <p>Key Id 配合ServiceProviderId一同输入，不指定则默认选用最近创建的Key</p>
     * @param string $ModelPath <p>模型列表端点路径，可选</p><p>默认值：/v1/models</p>
     * @param string $ModelProtocol <p>模型协议</p>
     * @param string $ModelProvider <p>模型提供商</p>
     * @param string $ServiceProviderId <p>BYOK 业务 ID，可选</p><p>格式：byok-xxxxxxxx，预留参数</p>
     * @param string $CMRPrivateNetworkTunnelId <p>    CMR 私网管道ID </p>
     * @param string $ConnectionType <p>连接方式。可选值：Public（沿用原有接入方式）、IntranetAccess（内网接入 / Intranet Access）。内网接入当前仅适用于TokenHub按量服务，不支持Token Plan。内网地址及文本请求路径由平台确定，不传ApiBase、HostHeader、VerifySSL或私网管道参数。</p><p>通过ServiceProviderId读取已有接入时，不传则使用已保存的连接方式，显式传入必须与实例一致；其他情况不传默认Public。创建前查询内网模型时，须提供ModelProvider=tokenhub、ModelProtocol=tokenhub、ApiKey及IntranetSite。服务端根据IntranetSite选择的站点与地域确定目标，目录路径固定，无需提供ModelPath。</p>
     * @param string $IntranetSite <p>内网接入站点，标识用户选择的账号站点及地域，取值与CreateModel的IntranetSite一致。仅ConnectionType=IntranetAccess时有效；Public时不允许传入。</p><p>支持中英文输入，取值须与下列文案之一完全一致（英文 / 中文等价）：</p><ul><li>Mainland Account (Guangzhou) - Pay-as-you-go / 国内站（广州）· 按量计费：国内站账号，广州地域</li><li>Mainland Account (Singapore) - Pay-as-you-go / 国内站（新加坡）· 按量计费：国内站账号，新加坡地域</li><li>International Account (Guangzhou) - Pay-as-you-go / 国际站（广州）· 按量计费：国际站账号，广州地域</li><li>International Account (Singapore) - Pay-as-you-go / 国际站（新加坡）· 按量计费：国际站账号，新加坡地域</li></ul><p>创建前测试/查询内网时必填，服务端按该站点地域确定内网目标，不再按主账号站点及公共参数Region推断，以保证测试目标与CreateModel最终创建的目标一致。通过ServiceProviderId读取已有内网接入时可不传，使用实例已保存的站点；显式传入必须与实例一致。取值不在上述范围内或该站点地域未配置内网目标时返回InvalidParameter。</p>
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

        if (array_key_exists("ApiBase",$param) and $param["ApiBase"] !== null) {
            $this->ApiBase = $param["ApiBase"];
        }

        if (array_key_exists("ApiKey",$param) and $param["ApiKey"] !== null) {
            $this->ApiKey = $param["ApiKey"];
        }

        if (array_key_exists("HostHeader",$param) and $param["HostHeader"] !== null) {
            $this->HostHeader = $param["HostHeader"];
        }

        if (array_key_exists("KeyId",$param) and $param["KeyId"] !== null) {
            $this->KeyId = $param["KeyId"];
        }

        if (array_key_exists("ModelPath",$param) and $param["ModelPath"] !== null) {
            $this->ModelPath = $param["ModelPath"];
        }

        if (array_key_exists("ModelProtocol",$param) and $param["ModelProtocol"] !== null) {
            $this->ModelProtocol = $param["ModelProtocol"];
        }

        if (array_key_exists("ModelProvider",$param) and $param["ModelProvider"] !== null) {
            $this->ModelProvider = $param["ModelProvider"];
        }

        if (array_key_exists("ServiceProviderId",$param) and $param["ServiceProviderId"] !== null) {
            $this->ServiceProviderId = $param["ServiceProviderId"];
        }

        if (array_key_exists("CMRPrivateNetworkTunnelId",$param) and $param["CMRPrivateNetworkTunnelId"] !== null) {
            $this->CMRPrivateNetworkTunnelId = $param["CMRPrivateNetworkTunnelId"];
        }

        if (array_key_exists("ConnectionType",$param) and $param["ConnectionType"] !== null) {
            $this->ConnectionType = $param["ConnectionType"];
        }

        if (array_key_exists("IntranetSite",$param) and $param["IntranetSite"] !== null) {
            $this->IntranetSite = $param["IntranetSite"];
        }
    }
}
