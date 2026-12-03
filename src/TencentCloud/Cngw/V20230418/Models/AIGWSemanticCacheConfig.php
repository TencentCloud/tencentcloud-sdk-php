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
 * 语义缓存配置
 *
 * @method boolean getEnable() 获取<p>开启语义缓存</p>
 * @method void setEnable(boolean $Enable) 设置<p>开启语义缓存</p>
 * @method float getSimilarityThreshold() 获取<p>语义相似度</p>
 * @method void setSimilarityThreshold(float $SimilarityThreshold) 设置<p>语义相似度</p>
 * @method integer getMaxTokenDistance() 获取<p>最大token距离</p>
 * @method void setMaxTokenDistance(integer $MaxTokenDistance) 设置<p>最大token距离</p>
 * @method integer getTTL() 获取<p>缓存超时时间</p><p>单位：秒</p>
 * @method void setTTL(integer $TTL) 设置<p>缓存超时时间</p><p>单位：秒</p>
 * @method AIGWVDBConfig getVDBConfig() 获取<p>vdb 配置</p>
 * @method void setVDBConfig(AIGWVDBConfig $VDBConfig) 设置<p>vdb 配置</p>
 * @method string getVectorStoreType() 获取<p>语义缓存配置类型</p><p>枚举值：</p><ul><li>ES： ES</li><li>VDB： VDB</li></ul>
 * @method void setVectorStoreType(string $VectorStoreType) 设置<p>语义缓存配置类型</p><p>枚举值：</p><ul><li>ES： ES</li><li>VDB： VDB</li></ul>
 * @method AIGWESConfig getESConfig() 获取<p>ES 配置信息</p>
 * @method void setESConfig(AIGWESConfig $ESConfig) 设置<p>ES 配置信息</p>
 */
class AIGWSemanticCacheConfig extends AbstractModel
{
    /**
     * @var boolean <p>开启语义缓存</p>
     */
    public $Enable;

    /**
     * @var float <p>语义相似度</p>
     */
    public $SimilarityThreshold;

    /**
     * @var integer <p>最大token距离</p>
     */
    public $MaxTokenDistance;

    /**
     * @var integer <p>缓存超时时间</p><p>单位：秒</p>
     */
    public $TTL;

    /**
     * @var AIGWVDBConfig <p>vdb 配置</p>
     */
    public $VDBConfig;

    /**
     * @var string <p>语义缓存配置类型</p><p>枚举值：</p><ul><li>ES： ES</li><li>VDB： VDB</li></ul>
     */
    public $VectorStoreType;

    /**
     * @var AIGWESConfig <p>ES 配置信息</p>
     */
    public $ESConfig;

    /**
     * @param boolean $Enable <p>开启语义缓存</p>
     * @param float $SimilarityThreshold <p>语义相似度</p>
     * @param integer $MaxTokenDistance <p>最大token距离</p>
     * @param integer $TTL <p>缓存超时时间</p><p>单位：秒</p>
     * @param AIGWVDBConfig $VDBConfig <p>vdb 配置</p>
     * @param string $VectorStoreType <p>语义缓存配置类型</p><p>枚举值：</p><ul><li>ES： ES</li><li>VDB： VDB</li></ul>
     * @param AIGWESConfig $ESConfig <p>ES 配置信息</p>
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

        if (array_key_exists("SimilarityThreshold",$param) and $param["SimilarityThreshold"] !== null) {
            $this->SimilarityThreshold = $param["SimilarityThreshold"];
        }

        if (array_key_exists("MaxTokenDistance",$param) and $param["MaxTokenDistance"] !== null) {
            $this->MaxTokenDistance = $param["MaxTokenDistance"];
        }

        if (array_key_exists("TTL",$param) and $param["TTL"] !== null) {
            $this->TTL = $param["TTL"];
        }

        if (array_key_exists("VDBConfig",$param) and $param["VDBConfig"] !== null) {
            $this->VDBConfig = new AIGWVDBConfig();
            $this->VDBConfig->deserialize($param["VDBConfig"]);
        }

        if (array_key_exists("VectorStoreType",$param) and $param["VectorStoreType"] !== null) {
            $this->VectorStoreType = $param["VectorStoreType"];
        }

        if (array_key_exists("ESConfig",$param) and $param["ESConfig"] !== null) {
            $this->ESConfig = new AIGWESConfig();
            $this->ESConfig->deserialize($param["ESConfig"]);
        }
    }
}
