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
 * 性能评测单个阶段（并发数/梯度）的评测结果
 *
 * @method integer getConcurrency() 获取<p>并发数</p>
 * @method void setConcurrency(integer $Concurrency) 设置<p>并发数</p>
 * @method integer getStageIndex() 获取<p>评测配置并发阶段下标</p>
 * @method void setStageIndex(integer $StageIndex) 设置<p>评测配置并发阶段下标</p>
 * @method string getStatus() 获取<p>评测状态</p><p>枚举值：</p><ul><li>FAILED： 失败</li></ul>
 * @method void setStatus(string $Status) 设置<p>评测状态</p><p>枚举值：</p><ul><li>FAILED： 失败</li></ul>
 * @method array getMetrics() 获取<p>性能指标列表</p>
 * @method void setMetrics(array $Metrics) 设置<p>性能指标列表</p>
 * @method array getTimeSeriesMetrics() 获取<p>时序数据</p>
 * @method void setTimeSeriesMetrics(array $TimeSeriesMetrics) 设置<p>时序数据</p>
 * @method float getLoad() 获取<p>负载阶段</p>
 * @method void setLoad(float $Load) 设置<p>负载阶段</p>
 * @method string getStartTime() 获取<p>开始时间</p><p>参数格式：2026-04-23 12:23:10</p>
 * @method void setStartTime(string $StartTime) 设置<p>开始时间</p><p>参数格式：2026-04-23 12:23:10</p>
 * @method string getEndTime() 获取<p>结束时间</p><p>参数格式：2026-04-23 12:23:10</p>
 * @method void setEndTime(string $EndTime) 设置<p>结束时间</p><p>参数格式：2026-04-23 12:23:10</p>
 */
class PerformanceStageMetrics extends AbstractModel
{
    /**
     * @var integer <p>并发数</p>
     */
    public $Concurrency;

    /**
     * @var integer <p>评测配置并发阶段下标</p>
     */
    public $StageIndex;

    /**
     * @var string <p>评测状态</p><p>枚举值：</p><ul><li>FAILED： 失败</li></ul>
     */
    public $Status;

    /**
     * @var array <p>性能指标列表</p>
     */
    public $Metrics;

    /**
     * @var array <p>时序数据</p>
     */
    public $TimeSeriesMetrics;

    /**
     * @var float <p>负载阶段</p>
     */
    public $Load;

    /**
     * @var string <p>开始时间</p><p>参数格式：2026-04-23 12:23:10</p>
     */
    public $StartTime;

    /**
     * @var string <p>结束时间</p><p>参数格式：2026-04-23 12:23:10</p>
     */
    public $EndTime;

    /**
     * @param integer $Concurrency <p>并发数</p>
     * @param integer $StageIndex <p>评测配置并发阶段下标</p>
     * @param string $Status <p>评测状态</p><p>枚举值：</p><ul><li>FAILED： 失败</li></ul>
     * @param array $Metrics <p>性能指标列表</p>
     * @param array $TimeSeriesMetrics <p>时序数据</p>
     * @param float $Load <p>负载阶段</p>
     * @param string $StartTime <p>开始时间</p><p>参数格式：2026-04-23 12:23:10</p>
     * @param string $EndTime <p>结束时间</p><p>参数格式：2026-04-23 12:23:10</p>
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
        if (array_key_exists("Concurrency",$param) and $param["Concurrency"] !== null) {
            $this->Concurrency = $param["Concurrency"];
        }

        if (array_key_exists("StageIndex",$param) and $param["StageIndex"] !== null) {
            $this->StageIndex = $param["StageIndex"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Metrics",$param) and $param["Metrics"] !== null) {
            $this->Metrics = [];
            foreach ($param["Metrics"] as $key => $value){
                $obj = new JudgedMetric();
                $obj->deserialize($value);
                array_push($this->Metrics, $obj);
            }
        }

        if (array_key_exists("TimeSeriesMetrics",$param) and $param["TimeSeriesMetrics"] !== null) {
            $this->TimeSeriesMetrics = [];
            foreach ($param["TimeSeriesMetrics"] as $key => $value){
                $obj = new PerformanceTimeSeriesPoint();
                $obj->deserialize($value);
                array_push($this->TimeSeriesMetrics, $obj);
            }
        }

        if (array_key_exists("Load",$param) and $param["Load"] !== null) {
            $this->Load = $param["Load"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }
    }
}
