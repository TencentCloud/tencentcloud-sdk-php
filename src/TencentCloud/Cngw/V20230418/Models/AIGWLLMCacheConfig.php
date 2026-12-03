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
 * 模型API 缓存配置
 *
 * @method string getGatewayId() 获取<p>网关实例ID</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例ID</p>
 * @method string getResourceType() 获取<p>资源类型</p><p>枚举值：</p><ul><li>ModelAPI： 模型API</li></ul>
 * @method void setResourceType(string $ResourceType) 设置<p>资源类型</p><p>枚举值：</p><ul><li>ModelAPI： 模型API</li></ul>
 * @method string getResourceId() 获取<p>资源ID</p>
 * @method void setResourceId(string $ResourceId) 设置<p>资源ID</p>
 * @method string getResourceName() 获取<p>资源名称</p>
 * @method void setResourceName(string $ResourceName) 设置<p>资源名称</p>
 * @method boolean getEnable() 获取<p>是否启用</p>
 * @method void setEnable(boolean $Enable) 设置<p>是否启用</p>
 * @method AIGWExactCacheConfig getExactCache() 获取<p>精确缓存配置</p>
 * @method void setExactCache(AIGWExactCacheConfig $ExactCache) 设置<p>精确缓存配置</p>
 * @method AIGWSemanticCacheConfig getSemanticCache() 获取<p>语义缓存配置</p>
 * @method void setSemanticCache(AIGWSemanticCacheConfig $SemanticCache) 设置<p>语义缓存配置</p>
 * @method boolean getEnableCacheIsolation() 获取<p>开启缓存隔离</p>
 * @method void setEnableCacheIsolation(boolean $EnableCacheIsolation) 设置<p>开启缓存隔离</p>
 * @method string getCacheIsolationDimension() 获取<p>缓存隔离维度</p>
 * @method void setCacheIsolationDimension(string $CacheIsolationDimension) 设置<p>缓存隔离维度</p>
 * @method boolean getCacheOnlySuccess() 获取<p>仅缓存成功请求</p>
 * @method void setCacheOnlySuccess(boolean $CacheOnlySuccess) 设置<p>仅缓存成功请求</p>
 * @method boolean getCacheHeaderIndicator() 获取<p>缓存header标识</p>
 * @method void setCacheHeaderIndicator(boolean $CacheHeaderIndicator) 设置<p>缓存header标识</p>
 * @method array getCacheTypes() 获取<p>缓存类型列表</p>
 * @method void setCacheTypes(array $CacheTypes) 设置<p>缓存类型列表</p>
 * @method string getCreateTime() 获取<p>创建时间</p><p>参数格式：yyyy-MM-dd HH-mm-ss</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间</p><p>参数格式：yyyy-MM-dd HH-mm-ss</p>
 * @method string getModifyTime() 获取<p>修改时间</p><p>参数格式：yyyy-MM-dd HH-mm-ss</p>
 * @method void setModifyTime(string $ModifyTime) 设置<p>修改时间</p><p>参数格式：yyyy-MM-dd HH-mm-ss</p>
 */
class AIGWLLMCacheConfig extends AbstractModel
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
     * @var string <p>资源名称</p>
     */
    public $ResourceName;

    /**
     * @var boolean <p>是否启用</p>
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
     * @var boolean <p>开启缓存隔离</p>
     */
    public $EnableCacheIsolation;

    /**
     * @var string <p>缓存隔离维度</p>
     */
    public $CacheIsolationDimension;

    /**
     * @var boolean <p>仅缓存成功请求</p>
     */
    public $CacheOnlySuccess;

    /**
     * @var boolean <p>缓存header标识</p>
     */
    public $CacheHeaderIndicator;

    /**
     * @var array <p>缓存类型列表</p>
     */
    public $CacheTypes;

    /**
     * @var string <p>创建时间</p><p>参数格式：yyyy-MM-dd HH-mm-ss</p>
     */
    public $CreateTime;

    /**
     * @var string <p>修改时间</p><p>参数格式：yyyy-MM-dd HH-mm-ss</p>
     */
    public $ModifyTime;

    /**
     * @param string $GatewayId <p>网关实例ID</p>
     * @param string $ResourceType <p>资源类型</p><p>枚举值：</p><ul><li>ModelAPI： 模型API</li></ul>
     * @param string $ResourceId <p>资源ID</p>
     * @param string $ResourceName <p>资源名称</p>
     * @param boolean $Enable <p>是否启用</p>
     * @param AIGWExactCacheConfig $ExactCache <p>精确缓存配置</p>
     * @param AIGWSemanticCacheConfig $SemanticCache <p>语义缓存配置</p>
     * @param boolean $EnableCacheIsolation <p>开启缓存隔离</p>
     * @param string $CacheIsolationDimension <p>缓存隔离维度</p>
     * @param boolean $CacheOnlySuccess <p>仅缓存成功请求</p>
     * @param boolean $CacheHeaderIndicator <p>缓存header标识</p>
     * @param array $CacheTypes <p>缓存类型列表</p>
     * @param string $CreateTime <p>创建时间</p><p>参数格式：yyyy-MM-dd HH-mm-ss</p>
     * @param string $ModifyTime <p>修改时间</p><p>参数格式：yyyy-MM-dd HH-mm-ss</p>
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

        if (array_key_exists("ResourceName",$param) and $param["ResourceName"] !== null) {
            $this->ResourceName = $param["ResourceName"];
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

        if (array_key_exists("CacheTypes",$param) and $param["CacheTypes"] !== null) {
            $this->CacheTypes = $param["CacheTypes"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }
    }
}
