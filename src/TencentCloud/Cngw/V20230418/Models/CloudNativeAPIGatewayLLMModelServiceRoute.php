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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 模型服务路由配置
 *
 * @method array getSelectedTypes() 获取<p>生效的路由策略，数组中必须恰好填写一项。顶层支持 Weighted（权重）、ModelName（模型名称）、IntentRoute（意图识别）、LatencyPriority（延迟优先）、TokenLengthRoute（Token 长度）、CacheAwareRoute（缓存感知）和 Auto（智能路由）。TokenLengthRoute 的二级目标支持 ModelService（固定模型服务）、Weighted 和 LatencyPriority。选择 Auto 时须填写 AutoRouteConfig，网关版本须为 3.9.9 或更高并支持智能路由。开启 AUTO 智能压缩时，场景须为文本生成（Chat）。</p>
 * @method void setSelectedTypes(array $SelectedTypes) 设置<p>生效的路由策略，数组中必须恰好填写一项。顶层支持 Weighted（权重）、ModelName（模型名称）、IntentRoute（意图识别）、LatencyPriority（延迟优先）、TokenLengthRoute（Token 长度）、CacheAwareRoute（缓存感知）和 Auto（智能路由）。TokenLengthRoute 的二级目标支持 ModelService（固定模型服务）、Weighted 和 LatencyPriority。选择 Auto 时须填写 AutoRouteConfig，网关版本须为 3.9.9 或更高并支持智能路由。开启 AUTO 智能压缩时，场景须为文本生成（Chat）。</p>
 * @method array getWeightedConfig() 获取<p>权重路由配置，最多10个</p>
 * @method void setWeightedConfig(array $WeightedConfig) 设置<p>权重路由配置，最多10个</p>
 * @method array getModelNameConfig() 获取<p>模型名称路由配置，最多10个</p>
 * @method void setModelNameConfig(array $ModelNameConfig) 设置<p>模型名称路由配置，最多10个</p>
 * @method AIGWIntentRoute getIntentRouteConfig() 获取<p>意图识别</p>
 * @method void setIntentRouteConfig(AIGWIntentRoute $IntentRouteConfig) 设置<p>意图识别</p>
 * @method AIGWLatencyPriorityConfig getLatencyPriorityConfig() 获取<p>延迟路由</p>
 * @method void setLatencyPriorityConfig(AIGWLatencyPriorityConfig $LatencyPriorityConfig) 设置<p>延迟路由</p>
 * @method AIGWCacheAwareRouteConfig getCacheAwareRouteConfig() 获取<p>前缀缓存感知路由</p>
 * @method void setCacheAwareRouteConfig(AIGWCacheAwareRouteConfig $CacheAwareRouteConfig) 设置<p>前缀缓存感知路由</p>
 * @method AIGWTokenLengthRoute getTokenLengthRouteConfig() 获取<p>token 长度路</p>
 * @method void setTokenLengthRouteConfig(AIGWTokenLengthRoute $TokenLengthRouteConfig) 设置<p>token 长度路</p>
 * @method AIGWRouteSessionAffinityConfig getRouteSessionAffinityConfig() 获取<p>路由会话亲和配置</p>
 * @method void setRouteSessionAffinityConfig(AIGWRouteSessionAffinityConfig $RouteSessionAffinityConfig) 设置<p>路由会话亲和配置</p>
 * @method AIGWAutoRouteConfig getAutoRouteConfig() 获取<p>AUTO 智能路由配置。SelectedTypes 为 Auto 时必填。</p>
 * @method void setAutoRouteConfig(AIGWAutoRouteConfig $AutoRouteConfig) 设置<p>AUTO 智能路由配置。SelectedTypes 为 Auto 时必填。</p>
 * @method boolean getCaseInsensitive() 获取<p>模型名称匹配是否忽略大小写。开启后按 ModelName 路由时，请求模型名与 MatchModelName 规则比较不区分大小写。仅网关版本 &gt;= 3.9.9 支持，低版本返回该字段为 null。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCaseInsensitive(boolean $CaseInsensitive) 设置<p>模型名称匹配是否忽略大小写。开启后按 ModelName 路由时，请求模型名与 MatchModelName 规则比较不区分大小写。仅网关版本 &gt;= 3.9.9 支持，低版本返回该字段为 null。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class CloudNativeAPIGatewayLLMModelServiceRoute extends AbstractModel
{
    /**
     * @var array <p>生效的路由策略，数组中必须恰好填写一项。顶层支持 Weighted（权重）、ModelName（模型名称）、IntentRoute（意图识别）、LatencyPriority（延迟优先）、TokenLengthRoute（Token 长度）、CacheAwareRoute（缓存感知）和 Auto（智能路由）。TokenLengthRoute 的二级目标支持 ModelService（固定模型服务）、Weighted 和 LatencyPriority。选择 Auto 时须填写 AutoRouteConfig，网关版本须为 3.9.9 或更高并支持智能路由。开启 AUTO 智能压缩时，场景须为文本生成（Chat）。</p>
     */
    public $SelectedTypes;

    /**
     * @var array <p>权重路由配置，最多10个</p>
     */
    public $WeightedConfig;

    /**
     * @var array <p>模型名称路由配置，最多10个</p>
     */
    public $ModelNameConfig;

    /**
     * @var AIGWIntentRoute <p>意图识别</p>
     */
    public $IntentRouteConfig;

    /**
     * @var AIGWLatencyPriorityConfig <p>延迟路由</p>
     */
    public $LatencyPriorityConfig;

    /**
     * @var AIGWCacheAwareRouteConfig <p>前缀缓存感知路由</p>
     */
    public $CacheAwareRouteConfig;

    /**
     * @var AIGWTokenLengthRoute <p>token 长度路</p>
     */
    public $TokenLengthRouteConfig;

    /**
     * @var AIGWRouteSessionAffinityConfig <p>路由会话亲和配置</p>
     */
    public $RouteSessionAffinityConfig;

    /**
     * @var AIGWAutoRouteConfig <p>AUTO 智能路由配置。SelectedTypes 为 Auto 时必填。</p>
     */
    public $AutoRouteConfig;

    /**
     * @var boolean <p>模型名称匹配是否忽略大小写。开启后按 ModelName 路由时，请求模型名与 MatchModelName 规则比较不区分大小写。仅网关版本 &gt;= 3.9.9 支持，低版本返回该字段为 null。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CaseInsensitive;

    /**
     * @param array $SelectedTypes <p>生效的路由策略，数组中必须恰好填写一项。顶层支持 Weighted（权重）、ModelName（模型名称）、IntentRoute（意图识别）、LatencyPriority（延迟优先）、TokenLengthRoute（Token 长度）、CacheAwareRoute（缓存感知）和 Auto（智能路由）。TokenLengthRoute 的二级目标支持 ModelService（固定模型服务）、Weighted 和 LatencyPriority。选择 Auto 时须填写 AutoRouteConfig，网关版本须为 3.9.9 或更高并支持智能路由。开启 AUTO 智能压缩时，场景须为文本生成（Chat）。</p>
     * @param array $WeightedConfig <p>权重路由配置，最多10个</p>
     * @param array $ModelNameConfig <p>模型名称路由配置，最多10个</p>
     * @param AIGWIntentRoute $IntentRouteConfig <p>意图识别</p>
     * @param AIGWLatencyPriorityConfig $LatencyPriorityConfig <p>延迟路由</p>
     * @param AIGWCacheAwareRouteConfig $CacheAwareRouteConfig <p>前缀缓存感知路由</p>
     * @param AIGWTokenLengthRoute $TokenLengthRouteConfig <p>token 长度路</p>
     * @param AIGWRouteSessionAffinityConfig $RouteSessionAffinityConfig <p>路由会话亲和配置</p>
     * @param AIGWAutoRouteConfig $AutoRouteConfig <p>AUTO 智能路由配置。SelectedTypes 为 Auto 时必填。</p>
     * @param boolean $CaseInsensitive <p>模型名称匹配是否忽略大小写。开启后按 ModelName 路由时，请求模型名与 MatchModelName 规则比较不区分大小写。仅网关版本 &gt;= 3.9.9 支持，低版本返回该字段为 null。</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("SelectedTypes",$param) and $param["SelectedTypes"] !== null) {
            $this->SelectedTypes = $param["SelectedTypes"];
        }

        if (array_key_exists("WeightedConfig",$param) and $param["WeightedConfig"] !== null) {
            $this->WeightedConfig = [];
            foreach ($param["WeightedConfig"] as $key => $value){
                $obj = new CloudNativeAPIGatewayLLMModelServiceRouteWeightedStrategy();
                $obj->deserialize($value);
                array_push($this->WeightedConfig, $obj);
            }
        }

        if (array_key_exists("ModelNameConfig",$param) and $param["ModelNameConfig"] !== null) {
            $this->ModelNameConfig = [];
            foreach ($param["ModelNameConfig"] as $key => $value){
                $obj = new CloudNativeAPIGatewayLLMModelServiceRouteModelNameStrategy();
                $obj->deserialize($value);
                array_push($this->ModelNameConfig, $obj);
            }
        }

        if (array_key_exists("IntentRouteConfig",$param) and $param["IntentRouteConfig"] !== null) {
            $this->IntentRouteConfig = new AIGWIntentRoute();
            $this->IntentRouteConfig->deserialize($param["IntentRouteConfig"]);
        }

        if (array_key_exists("LatencyPriorityConfig",$param) and $param["LatencyPriorityConfig"] !== null) {
            $this->LatencyPriorityConfig = new AIGWLatencyPriorityConfig();
            $this->LatencyPriorityConfig->deserialize($param["LatencyPriorityConfig"]);
        }

        if (array_key_exists("CacheAwareRouteConfig",$param) and $param["CacheAwareRouteConfig"] !== null) {
            $this->CacheAwareRouteConfig = new AIGWCacheAwareRouteConfig();
            $this->CacheAwareRouteConfig->deserialize($param["CacheAwareRouteConfig"]);
        }

        if (array_key_exists("TokenLengthRouteConfig",$param) and $param["TokenLengthRouteConfig"] !== null) {
            $this->TokenLengthRouteConfig = new AIGWTokenLengthRoute();
            $this->TokenLengthRouteConfig->deserialize($param["TokenLengthRouteConfig"]);
        }

        if (array_key_exists("RouteSessionAffinityConfig",$param) and $param["RouteSessionAffinityConfig"] !== null) {
            $this->RouteSessionAffinityConfig = new AIGWRouteSessionAffinityConfig();
            $this->RouteSessionAffinityConfig->deserialize($param["RouteSessionAffinityConfig"]);
        }

        if (array_key_exists("AutoRouteConfig",$param) and $param["AutoRouteConfig"] !== null) {
            $this->AutoRouteConfig = new AIGWAutoRouteConfig();
            $this->AutoRouteConfig->deserialize($param["AutoRouteConfig"]);
        }

        if (array_key_exists("CaseInsensitive",$param) and $param["CaseInsensitive"] !== null) {
            $this->CaseInsensitive = $param["CaseInsensitive"];
        }
    }
}
