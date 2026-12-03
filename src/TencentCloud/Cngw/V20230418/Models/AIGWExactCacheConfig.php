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
 * 精确缓存配置
 *
 * @method boolean getEnable() 获取<p>开启精确缓存</p>
 * @method void setEnable(boolean $Enable) 设置<p>开启精确缓存</p>
 * @method integer getTTL() 获取<p>缓存超时时间</p>
 * @method void setTTL(integer $TTL) 设置<p>缓存超时时间</p>
 * @method string getCacheKeyStrategy() 获取<p>缓存策略</p>
 * @method void setCacheKeyStrategy(string $CacheKeyStrategy) 设置<p>缓存策略</p>
 * @method string getCacheKeyDimension() 获取<p>缓存维度</p><p>枚举值：</p><ul><li>OnlyMessage： 仅消息</li><li>MessageWithTool： 消息和工具</li></ul>
 * @method void setCacheKeyDimension(string $CacheKeyDimension) 设置<p>缓存维度</p><p>枚举值：</p><ul><li>OnlyMessage： 仅消息</li><li>MessageWithTool： 消息和工具</li></ul>
 * @method integer getMaxChainDepth() 获取<p>最大对话深度</p>
 * @method void setMaxChainDepth(integer $MaxChainDepth) 设置<p>最大对话深度</p>
 * @method AIGWRedisConfig getRedisConfig() 获取<p>redis配置</p>
 * @method void setRedisConfig(AIGWRedisConfig $RedisConfig) 设置<p>redis配置</p>
 */
class AIGWExactCacheConfig extends AbstractModel
{
    /**
     * @var boolean <p>开启精确缓存</p>
     */
    public $Enable;

    /**
     * @var integer <p>缓存超时时间</p>
     */
    public $TTL;

    /**
     * @var string <p>缓存策略</p>
     */
    public $CacheKeyStrategy;

    /**
     * @var string <p>缓存维度</p><p>枚举值：</p><ul><li>OnlyMessage： 仅消息</li><li>MessageWithTool： 消息和工具</li></ul>
     */
    public $CacheKeyDimension;

    /**
     * @var integer <p>最大对话深度</p>
     */
    public $MaxChainDepth;

    /**
     * @var AIGWRedisConfig <p>redis配置</p>
     */
    public $RedisConfig;

    /**
     * @param boolean $Enable <p>开启精确缓存</p>
     * @param integer $TTL <p>缓存超时时间</p>
     * @param string $CacheKeyStrategy <p>缓存策略</p>
     * @param string $CacheKeyDimension <p>缓存维度</p><p>枚举值：</p><ul><li>OnlyMessage： 仅消息</li><li>MessageWithTool： 消息和工具</li></ul>
     * @param integer $MaxChainDepth <p>最大对话深度</p>
     * @param AIGWRedisConfig $RedisConfig <p>redis配置</p>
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
        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("TTL",$param) and $param["TTL"] !== null) {
            $this->TTL = $param["TTL"];
        }

        if (array_key_exists("CacheKeyStrategy",$param) and $param["CacheKeyStrategy"] !== null) {
            $this->CacheKeyStrategy = $param["CacheKeyStrategy"];
        }

        if (array_key_exists("CacheKeyDimension",$param) and $param["CacheKeyDimension"] !== null) {
            $this->CacheKeyDimension = $param["CacheKeyDimension"];
        }

        if (array_key_exists("MaxChainDepth",$param) and $param["MaxChainDepth"] !== null) {
            $this->MaxChainDepth = $param["MaxChainDepth"];
        }

        if (array_key_exists("RedisConfig",$param) and $param["RedisConfig"] !== null) {
            $this->RedisConfig = new AIGWRedisConfig();
            $this->RedisConfig->deserialize($param["RedisConfig"]);
        }
    }
}
