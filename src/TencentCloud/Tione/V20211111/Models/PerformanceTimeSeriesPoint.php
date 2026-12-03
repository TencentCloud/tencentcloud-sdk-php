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
 * 性能评测时序数据点
 *
 * @method string getTimestamp() 获取数据点时间戳，RFC3339 格式，如 `2026-04-01T10:00:30+08:00`
 * @method void setTimestamp(string $Timestamp) 设置数据点时间戳，RFC3339 格式，如 `2026-04-01T10:00:30+08:00`
 * @method integer getElapsedSeconds() 获取距离评测开始的秒数
 * @method void setElapsedSeconds(integer $ElapsedSeconds) 设置距离评测开始的秒数
 * @method array getMetrics() 获取该时刻的各项指标值
 * @method void setMetrics(array $Metrics) 设置该时刻的各项指标值
 */
class PerformanceTimeSeriesPoint extends AbstractModel
{
    /**
     * @var string 数据点时间戳，RFC3339 格式，如 `2026-04-01T10:00:30+08:00`
     */
    public $Timestamp;

    /**
     * @var integer 距离评测开始的秒数
     */
    public $ElapsedSeconds;

    /**
     * @var array 该时刻的各项指标值
     */
    public $Metrics;

    /**
     * @param string $Timestamp 数据点时间戳，RFC3339 格式，如 `2026-04-01T10:00:30+08:00`
     * @param integer $ElapsedSeconds 距离评测开始的秒数
     * @param array $Metrics 该时刻的各项指标值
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
        if (array_key_exists("Timestamp",$param) and $param["Timestamp"] !== null) {
            $this->Timestamp = $param["Timestamp"];
        }

        if (array_key_exists("ElapsedSeconds",$param) and $param["ElapsedSeconds"] !== null) {
            $this->ElapsedSeconds = $param["ElapsedSeconds"];
        }

        if (array_key_exists("Metrics",$param) and $param["Metrics"] !== null) {
            $this->Metrics = [];
            foreach ($param["Metrics"] as $key => $value){
                $obj = new JudgedMetric();
                $obj->deserialize($value);
                array_push($this->Metrics, $obj);
            }
        }
    }
}
