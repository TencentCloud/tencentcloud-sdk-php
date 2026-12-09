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
 * ModifyModelRouterAttributes请求参数结构体
 *
 * @method string getModelRouterId() 获取<p>模型路由ID</p>
 * @method void setModelRouterId(string $ModelRouterId) 设置<p>模型路由ID</p>
 * @method string getCertId() 获取<p>新的 HTTPS 证书ID，用于替换实例 HTTPS 服务端点当前绑定的证书。常用于证书到期前的更换场景。</p><p>使用限制：</p><ul><li>仅企业型（Enterprise）且服务端点协议为 HTTPS 的实例支持修改证书。</li><li>证书须为 SSL 证书控制台中状态为“已签发”（可用）且未过期的服务器证书（SVR 类型）。可在 <a href="https://console.cloud.tencent.com/ssl">SSL 证书控制台</a> 查看证书ID。</li><li>替换后新证书立即生效，过程中不会中断业务流量。</li><li>若传入的证书与当前绑定的证书相同，接口直接返回成功，不做任何变更。</li></ul><p>不传则证书保持不变。可通过 <code>DescribeModelRouterDetail</code> 接口的 <code>ServiceEndPoints.CertId</code> 字段查询当前绑定的证书。</p>
 * @method void setCertId(string $CertId) 设置<p>新的 HTTPS 证书ID，用于替换实例 HTTPS 服务端点当前绑定的证书。常用于证书到期前的更换场景。</p><p>使用限制：</p><ul><li>仅企业型（Enterprise）且服务端点协议为 HTTPS 的实例支持修改证书。</li><li>证书须为 SSL 证书控制台中状态为“已签发”（可用）且未过期的服务器证书（SVR 类型）。可在 <a href="https://console.cloud.tencent.com/ssl">SSL 证书控制台</a> 查看证书ID。</li><li>替换后新证书立即生效，过程中不会中断业务流量。</li><li>若传入的证书与当前绑定的证书相同，接口直接返回成功，不做任何变更。</li></ul><p>不传则证书保持不变。可通过 <code>DescribeModelRouterDetail</code> 接口的 <code>ServiceEndPoints.CertId</code> 字段查询当前绑定的证书。</p>
 * @method string getModelRouterName() 获取<p>模型路由名称</p>
 * @method void setModelRouterName(string $ModelRouterName) 设置<p>模型路由名称</p>
 * @method RateLimitConfigForModelRouter getRateLimitConfig() 获取<p>限速配置</p>
 * @method void setRateLimitConfig(RateLimitConfigForModelRouter $RateLimitConfig) 设置<p>限速配置</p>
 * @method RouterSettingWithFallBack getRouterSetting() 获取<p>路由配置</p>
 * @method void setRouterSetting(RouterSettingWithFallBack $RouterSetting) 设置<p>路由配置</p>
 * @method integer getBandwidth() 获取<p>带宽</p><p>取值范围：[1, 2048]</p><p>单位：Mbps</p>
 * @method void setBandwidth(integer $Bandwidth) 设置<p>带宽</p><p>取值范围：[1, 2048]</p><p>单位：Mbps</p>
 * @method string getCapability() 获取<p>模型输出模态</p><p>枚举值：</p><ul><li>chat： 文本</li><li>embedding： 向量</li><li>video： 视频</li><li>rerank： 重排序</li><li>realtime： 实时语音；选择此能力时需要提供 RealtimeConfig</li></ul>
 * @method void setCapability(string $Capability) 设置<p>模型输出模态</p><p>枚举值：</p><ul><li>chat： 文本</li><li>embedding： 向量</li><li>video： 视频</li><li>rerank： 重排序</li><li>realtime： 实时语音；选择此能力时需要提供 RealtimeConfig</li></ul>
 * @method EmbeddingConfig getEmbeddingConfig() 获取<p>Embedding 调度配置</p><p>传入该参数时，必须传Capability为embedding</p>
 * @method void setEmbeddingConfig(EmbeddingConfig $EmbeddingConfig) 设置<p>Embedding 调度配置</p><p>传入该参数时，必须传Capability为embedding</p>
 * @method VideoConfig getVideoConfig() 获取<p>Video 调度配置</p>
 * @method void setVideoConfig(VideoConfig $VideoConfig) 设置<p>Video 调度配置</p>
 * @method RerankConfig getRerankConfig() 获取<p>Rerank 调度配置</p><p>传入该参数时，必须传Capability为rerank</p>
 * @method void setRerankConfig(RerankConfig $RerankConfig) 设置<p>Rerank 调度配置</p><p>传入该参数时，必须传Capability为rerank</p>
 * @method DecisionsConfig getDecisionsConfig() 获取<p>Decisions 调度配置</p>
 * @method void setDecisionsConfig(DecisionsConfig $DecisionsConfig) 设置<p>Decisions 调度配置</p>
 * @method ImageConfig getImageConfig() 获取<p>Images 生图配置</p>
 * @method void setImageConfig(ImageConfig $ImageConfig) 设置<p>Images 生图配置</p>
 * @method RedirectConfig getRedirectConfig() 获取<p>实例重定向配置</p>
 * @method void setRedirectConfig(RedirectConfig $RedirectConfig) 设置<p>实例重定向配置</p>
 * @method string getSchema() 获取<p>网络协议</p>
 * @method void setSchema(string $Schema) 设置<p>网络协议</p>
 * @method integer getPort() 获取<p>监听端口</p><p>取值范围：[1, 65535]</p>
 * @method void setPort(integer $Port) 设置<p>监听端口</p><p>取值范围：[1, 65535]</p>
 * @method RealtimeConfig getRealtimeConfig() 获取<p>Realtime 路由配置。Capability=realtime 时需要提供，用于局部更新 realtime 能力配置。</p><p>入参限制：仅 Capability=realtime 时允许设置；不能与其他能力配置、ModelRouterName、RateLimitConfig、RouterSetting、Schema、Port、CertId、Bandwidth 或 RedirectConfig 同时修改。</p><p>未提供的子字段保留旧值；切换策略时清理旧策略参数，显式 0 生效。不接受 null。</p>
 * @method void setRealtimeConfig(RealtimeConfig $RealtimeConfig) 设置<p>Realtime 路由配置。Capability=realtime 时需要提供，用于局部更新 realtime 能力配置。</p><p>入参限制：仅 Capability=realtime 时允许设置；不能与其他能力配置、ModelRouterName、RateLimitConfig、RouterSetting、Schema、Port、CertId、Bandwidth 或 RedirectConfig 同时修改。</p><p>未提供的子字段保留旧值；切换策略时清理旧策略参数，显式 0 生效。不接受 null。</p>
 * @method QoSConfig getQoSConfig() 获取<p>QoS配置</p>
 * @method void setQoSConfig(QoSConfig $QoSConfig) 设置<p>QoS配置</p>
 * @method integer getInferenceTimeoutSeconds() 获取<p>修改推理总时限（秒），取值 30～900，不传表示不修改。修改是异步任务，任务成功后才生效。</p><p>取值范围：[30, 900]</p><p>默认值：300</p>
 * @method void setInferenceTimeoutSeconds(integer $InferenceTimeoutSeconds) 设置<p>修改推理总时限（秒），取值 30～900，不传表示不修改。修改是异步任务，任务成功后才生效。</p><p>取值范围：[30, 900]</p><p>默认值：300</p>
 */
class ModifyModelRouterAttributesRequest extends AbstractModel
{
    /**
     * @var string <p>模型路由ID</p>
     */
    public $ModelRouterId;

    /**
     * @var string <p>新的 HTTPS 证书ID，用于替换实例 HTTPS 服务端点当前绑定的证书。常用于证书到期前的更换场景。</p><p>使用限制：</p><ul><li>仅企业型（Enterprise）且服务端点协议为 HTTPS 的实例支持修改证书。</li><li>证书须为 SSL 证书控制台中状态为“已签发”（可用）且未过期的服务器证书（SVR 类型）。可在 <a href="https://console.cloud.tencent.com/ssl">SSL 证书控制台</a> 查看证书ID。</li><li>替换后新证书立即生效，过程中不会中断业务流量。</li><li>若传入的证书与当前绑定的证书相同，接口直接返回成功，不做任何变更。</li></ul><p>不传则证书保持不变。可通过 <code>DescribeModelRouterDetail</code> 接口的 <code>ServiceEndPoints.CertId</code> 字段查询当前绑定的证书。</p>
     */
    public $CertId;

    /**
     * @var string <p>模型路由名称</p>
     */
    public $ModelRouterName;

    /**
     * @var RateLimitConfigForModelRouter <p>限速配置</p>
     */
    public $RateLimitConfig;

    /**
     * @var RouterSettingWithFallBack <p>路由配置</p>
     */
    public $RouterSetting;

    /**
     * @var integer <p>带宽</p><p>取值范围：[1, 2048]</p><p>单位：Mbps</p>
     */
    public $Bandwidth;

    /**
     * @var string <p>模型输出模态</p><p>枚举值：</p><ul><li>chat： 文本</li><li>embedding： 向量</li><li>video： 视频</li><li>rerank： 重排序</li><li>realtime： 实时语音；选择此能力时需要提供 RealtimeConfig</li></ul>
     */
    public $Capability;

    /**
     * @var EmbeddingConfig <p>Embedding 调度配置</p><p>传入该参数时，必须传Capability为embedding</p>
     */
    public $EmbeddingConfig;

    /**
     * @var VideoConfig <p>Video 调度配置</p>
     */
    public $VideoConfig;

    /**
     * @var RerankConfig <p>Rerank 调度配置</p><p>传入该参数时，必须传Capability为rerank</p>
     */
    public $RerankConfig;

    /**
     * @var DecisionsConfig <p>Decisions 调度配置</p>
     */
    public $DecisionsConfig;

    /**
     * @var ImageConfig <p>Images 生图配置</p>
     */
    public $ImageConfig;

    /**
     * @var RedirectConfig <p>实例重定向配置</p>
     */
    public $RedirectConfig;

    /**
     * @var string <p>网络协议</p>
     */
    public $Schema;

    /**
     * @var integer <p>监听端口</p><p>取值范围：[1, 65535]</p>
     */
    public $Port;

    /**
     * @var RealtimeConfig <p>Realtime 路由配置。Capability=realtime 时需要提供，用于局部更新 realtime 能力配置。</p><p>入参限制：仅 Capability=realtime 时允许设置；不能与其他能力配置、ModelRouterName、RateLimitConfig、RouterSetting、Schema、Port、CertId、Bandwidth 或 RedirectConfig 同时修改。</p><p>未提供的子字段保留旧值；切换策略时清理旧策略参数，显式 0 生效。不接受 null。</p>
     */
    public $RealtimeConfig;

    /**
     * @var QoSConfig <p>QoS配置</p>
     */
    public $QoSConfig;

    /**
     * @var integer <p>修改推理总时限（秒），取值 30～900，不传表示不修改。修改是异步任务，任务成功后才生效。</p><p>取值范围：[30, 900]</p><p>默认值：300</p>
     */
    public $InferenceTimeoutSeconds;

    /**
     * @param string $ModelRouterId <p>模型路由ID</p>
     * @param string $CertId <p>新的 HTTPS 证书ID，用于替换实例 HTTPS 服务端点当前绑定的证书。常用于证书到期前的更换场景。</p><p>使用限制：</p><ul><li>仅企业型（Enterprise）且服务端点协议为 HTTPS 的实例支持修改证书。</li><li>证书须为 SSL 证书控制台中状态为“已签发”（可用）且未过期的服务器证书（SVR 类型）。可在 <a href="https://console.cloud.tencent.com/ssl">SSL 证书控制台</a> 查看证书ID。</li><li>替换后新证书立即生效，过程中不会中断业务流量。</li><li>若传入的证书与当前绑定的证书相同，接口直接返回成功，不做任何变更。</li></ul><p>不传则证书保持不变。可通过 <code>DescribeModelRouterDetail</code> 接口的 <code>ServiceEndPoints.CertId</code> 字段查询当前绑定的证书。</p>
     * @param string $ModelRouterName <p>模型路由名称</p>
     * @param RateLimitConfigForModelRouter $RateLimitConfig <p>限速配置</p>
     * @param RouterSettingWithFallBack $RouterSetting <p>路由配置</p>
     * @param integer $Bandwidth <p>带宽</p><p>取值范围：[1, 2048]</p><p>单位：Mbps</p>
     * @param string $Capability <p>模型输出模态</p><p>枚举值：</p><ul><li>chat： 文本</li><li>embedding： 向量</li><li>video： 视频</li><li>rerank： 重排序</li><li>realtime： 实时语音；选择此能力时需要提供 RealtimeConfig</li></ul>
     * @param EmbeddingConfig $EmbeddingConfig <p>Embedding 调度配置</p><p>传入该参数时，必须传Capability为embedding</p>
     * @param VideoConfig $VideoConfig <p>Video 调度配置</p>
     * @param RerankConfig $RerankConfig <p>Rerank 调度配置</p><p>传入该参数时，必须传Capability为rerank</p>
     * @param DecisionsConfig $DecisionsConfig <p>Decisions 调度配置</p>
     * @param ImageConfig $ImageConfig <p>Images 生图配置</p>
     * @param RedirectConfig $RedirectConfig <p>实例重定向配置</p>
     * @param string $Schema <p>网络协议</p>
     * @param integer $Port <p>监听端口</p><p>取值范围：[1, 65535]</p>
     * @param RealtimeConfig $RealtimeConfig <p>Realtime 路由配置。Capability=realtime 时需要提供，用于局部更新 realtime 能力配置。</p><p>入参限制：仅 Capability=realtime 时允许设置；不能与其他能力配置、ModelRouterName、RateLimitConfig、RouterSetting、Schema、Port、CertId、Bandwidth 或 RedirectConfig 同时修改。</p><p>未提供的子字段保留旧值；切换策略时清理旧策略参数，显式 0 生效。不接受 null。</p>
     * @param QoSConfig $QoSConfig <p>QoS配置</p>
     * @param integer $InferenceTimeoutSeconds <p>修改推理总时限（秒），取值 30～900，不传表示不修改。修改是异步任务，任务成功后才生效。</p><p>取值范围：[30, 900]</p><p>默认值：300</p>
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
        if (array_key_exists("ModelRouterId",$param) and $param["ModelRouterId"] !== null) {
            $this->ModelRouterId = $param["ModelRouterId"];
        }

        if (array_key_exists("CertId",$param) and $param["CertId"] !== null) {
            $this->CertId = $param["CertId"];
        }

        if (array_key_exists("ModelRouterName",$param) and $param["ModelRouterName"] !== null) {
            $this->ModelRouterName = $param["ModelRouterName"];
        }

        if (array_key_exists("RateLimitConfig",$param) and $param["RateLimitConfig"] !== null) {
            $this->RateLimitConfig = new RateLimitConfigForModelRouter();
            $this->RateLimitConfig->deserialize($param["RateLimitConfig"]);
        }

        if (array_key_exists("RouterSetting",$param) and $param["RouterSetting"] !== null) {
            $this->RouterSetting = new RouterSettingWithFallBack();
            $this->RouterSetting->deserialize($param["RouterSetting"]);
        }

        if (array_key_exists("Bandwidth",$param) and $param["Bandwidth"] !== null) {
            $this->Bandwidth = $param["Bandwidth"];
        }

        if (array_key_exists("Capability",$param) and $param["Capability"] !== null) {
            $this->Capability = $param["Capability"];
        }

        if (array_key_exists("EmbeddingConfig",$param) and $param["EmbeddingConfig"] !== null) {
            $this->EmbeddingConfig = new EmbeddingConfig();
            $this->EmbeddingConfig->deserialize($param["EmbeddingConfig"]);
        }

        if (array_key_exists("VideoConfig",$param) and $param["VideoConfig"] !== null) {
            $this->VideoConfig = new VideoConfig();
            $this->VideoConfig->deserialize($param["VideoConfig"]);
        }

        if (array_key_exists("RerankConfig",$param) and $param["RerankConfig"] !== null) {
            $this->RerankConfig = new RerankConfig();
            $this->RerankConfig->deserialize($param["RerankConfig"]);
        }

        if (array_key_exists("DecisionsConfig",$param) and $param["DecisionsConfig"] !== null) {
            $this->DecisionsConfig = new DecisionsConfig();
            $this->DecisionsConfig->deserialize($param["DecisionsConfig"]);
        }

        if (array_key_exists("ImageConfig",$param) and $param["ImageConfig"] !== null) {
            $this->ImageConfig = new ImageConfig();
            $this->ImageConfig->deserialize($param["ImageConfig"]);
        }

        if (array_key_exists("RedirectConfig",$param) and $param["RedirectConfig"] !== null) {
            $this->RedirectConfig = new RedirectConfig();
            $this->RedirectConfig->deserialize($param["RedirectConfig"]);
        }

        if (array_key_exists("Schema",$param) and $param["Schema"] !== null) {
            $this->Schema = $param["Schema"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("RealtimeConfig",$param) and $param["RealtimeConfig"] !== null) {
            $this->RealtimeConfig = new RealtimeConfig();
            $this->RealtimeConfig->deserialize($param["RealtimeConfig"]);
        }

        if (array_key_exists("QoSConfig",$param) and $param["QoSConfig"] !== null) {
            $this->QoSConfig = new QoSConfig();
            $this->QoSConfig->deserialize($param["QoSConfig"]);
        }

        if (array_key_exists("InferenceTimeoutSeconds",$param) and $param["InferenceTimeoutSeconds"] !== null) {
            $this->InferenceTimeoutSeconds = $param["InferenceTimeoutSeconds"];
        }
    }
}
