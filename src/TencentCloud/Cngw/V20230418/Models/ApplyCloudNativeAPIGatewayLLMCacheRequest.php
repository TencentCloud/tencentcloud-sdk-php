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
 * ApplyCloudNativeAPIGatewayLLMCache请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关实例ID</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例ID</p>
 * @method string getResourceType() 获取<p>资源类型</p><p>枚举值：</p><ul><li>ModelAPI： 模型API</li></ul>
 * @method void setResourceType(string $ResourceType) 设置<p>资源类型</p><p>枚举值：</p><ul><li>ModelAPI： 模型API</li></ul>
 * @method string getResourceId() 获取<p>资源ID</p>
 * @method void setResourceId(string $ResourceId) 设置<p>资源ID</p>
 * @method boolean getEnable() 获取<p>是否开启</p>
 * @method void setEnable(boolean $Enable) 设置<p>是否开启</p>
 * @method AIGWExactCacheConfig getExactCache() 获取<p>精确缓存配置</p>
 * @method void setExactCache(AIGWExactCacheConfig $ExactCache) 设置<p>精确缓存配置</p>
 * @method AIGWSemanticCacheConfig getSemanticCache() 获取<p>语义缓存配置</p>
 * @method void setSemanticCache(AIGWSemanticCacheConfig $SemanticCache) 设置<p>语义缓存配置</p>
 * @method boolean getEnableCacheIsolation() 获取<p>是否开启缓存隔离</p>
 * @method void setEnableCacheIsolation(boolean $EnableCacheIsolation) 设置<p>是否开启缓存隔离</p>
 * @method string getCacheIsolationDimension() 获取<p>缓存隔离维度</p><p>枚举值：</p><ul><li>Consumer：按消费者隔离</li><li>ConsumerGroup：按消费者组隔离</li></ul>
 * @method void setCacheIsolationDimension(string $CacheIsolationDimension) 设置<p>缓存隔离维度</p><p>枚举值：</p><ul><li>Consumer：按消费者隔离</li><li>ConsumerGroup：按消费者组隔离</li></ul>
 * @method boolean getCacheOnlySuccess() 获取<p>只缓存成功的请求</p>
 * @method void setCacheOnlySuccess(boolean $CacheOnlySuccess) 设置<p>只缓存成功的请求</p>
 * @method boolean getCacheHeaderIndicator() 获取<p>缓存请求头</p>
 * @method void setCacheHeaderIndicator(boolean $CacheHeaderIndicator) 设置<p>缓存请求头</p>
 */
class ApplyCloudNativeAPIGatewayLLMCacheRequest extends AbstractModel
{
    /**
     * @var string <p>网关实例ID</p>
     */
    public $GatewayId;

    /**
     * @var string <p>资源类型</p><p>枚举值：</p><ul><li>ModelAPI： 模型API</li></ul>
     */
    public $ResourceType;

    /**
     * @var string <p>资源ID</p>
     */
    public $ResourceId;

    /**
     * @var boolean <p>是否开启</p>
     */
    public $Enable;

    /**
     * @var AIGWExactCacheConfig <p>精确缓存配置</p>
     */
    public $ExactCache;

    /**
     * @var AIGWSemanticCacheConfig <p>语义缓存配置</p>
     */
    public $SemanticCache;

    /**
     * @var boolean <p>是否开启缓存隔离</p>
     */
    public $EnableCacheIsolation;

    /**
     * @var string <p>缓存隔离维度</p><p>枚举值：</p><ul><li>Consumer：按消费者隔离</li><li>ConsumerGroup：按消费者组隔离</li></ul>
     */
    public $CacheIsolationDimension;

    /**
     * @var boolean <p>只缓存成功的请求</p>
     */
    public $CacheOnlySuccess;

    /**
     * @var boolean <p>缓存请求头</p>
     */
    public $CacheHeaderIndicator;

    /**
     * @param string $GatewayId <p>网关实例ID</p>
     * @param string $ResourceType <p>资源类型</p><p>枚举值：</p><ul><li>ModelAPI： 模型API</li></ul>
     * @param string $ResourceId <p>资源ID</p>
     * @param boolean $Enable <p>是否开启</p>
     * @param AIGWExactCacheConfig $ExactCache <p>精确缓存配置</p>
     * @param AIGWSemanticCacheConfig $SemanticCache <p>语义缓存配置</p>
     * @param boolean $EnableCacheIsolation <p>是否开启缓存隔离</p>
     * @param string $CacheIsolationDimension <p>缓存隔离维度</p><p>枚举值：</p><ul><li>Consumer：按消费者隔离</li><li>ConsumerGroup：按消费者组隔离</li></ul>
     * @param boolean $CacheOnlySuccess <p>只缓存成功的请求</p>
     * @param boolean $CacheHeaderIndicator <p>缓存请求头</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("ExactCache",$param) and $param["ExactCache"] !== null) {
            $this->ExactCache = new AIGWExactCacheConfig();
            $this->ExactCache->deserialize($param["ExactCache"]);
        }

        if (array_key_exists("SemanticCache",$param) and $param["SemanticCache"] !== null) {
            $this->SemanticCache = new AIGWSemanticCacheConfig();
            $this->SemanticCache->deserialize($param["SemanticCache"]);
        }

        if (array_key_exists("EnableCacheIsolation",$param) and $param["EnableCacheIsolation"] !== null) {
            $this->EnableCacheIsolation = $param["EnableCacheIsolation"];
        }

        if (array_key_exists("CacheIsolationDimension",$param) and $param["CacheIsolationDimension"] !== null) {
            $this->CacheIsolationDimension = $param["CacheIsolationDimension"];
        }

        if (array_key_exists("CacheOnlySuccess",$param) and $param["CacheOnlySuccess"] !== null) {
            $this->CacheOnlySuccess = $param["CacheOnlySuccess"];
        }

        if (array_key_exists("CacheHeaderIndicator",$param) and $param["CacheHeaderIndicator"] !== null) {
            $this->CacheHeaderIndicator = $param["CacheHeaderIndicator"];
        }
    }
}
