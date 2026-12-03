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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 模型评测预热配置
 *
 * @method integer getWarmupDurationInSeconds() 获取预热时长（秒）
 * @method void setWarmupDurationInSeconds(integer $WarmupDurationInSeconds) 设置预热时长（秒）
 * @method integer getWarmupConcurrency() 获取预热并发数
 * @method void setWarmupConcurrency(integer $WarmupConcurrency) 设置预热并发数
 * @method WarmupDataset getWarmupDataset() 获取预热数据集
 * @method void setWarmupDataset(WarmupDataset $WarmupDataset) 设置预热数据集
 */
class WarmupConfig extends AbstractModel
{
    /**
     * @var integer 预热时长（秒）
     */
    public $WarmupDurationInSeconds;

    /**
     * @var integer 预热并发数
     */
    public $WarmupConcurrency;

    /**
     * @var WarmupDataset 预热数据集
     */
    public $WarmupDataset;

    /**
     * @param integer $WarmupDurationInSeconds 预热时长（秒）
     * @param integer $WarmupConcurrency 预热并发数
     * @param WarmupDataset $WarmupDataset 预热数据集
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
        if (array_key_exists("WarmupDurationInSeconds",$param) and $param["WarmupDurationInSeconds"] !== null) {
            $this->WarmupDurationInSeconds = $param["WarmupDurationInSeconds"];
        }

        if (array_key_exists("WarmupConcurrency",$param) and $param["WarmupConcurrency"] !== null) {
            $this->WarmupConcurrency = $param["WarmupConcurrency"];
        }

        if (array_key_exists("WarmupDataset",$param) and $param["WarmupDataset"] !== null) {
            $this->WarmupDataset = new WarmupDataset();
            $this->WarmupDataset->deserialize($param["WarmupDataset"]);
        }
    }
}
