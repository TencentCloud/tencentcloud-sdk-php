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
 * LOG_REPLAY 回放结果与 CLS 原始日志的聚合对比
 *
 * @method array getMetrics() 获取扁平化的对比指标，Name 编码「<指标> <维度> <统计量>」，例如： "Output Tokens Diff P90"、"Latency Replay Mean"、"TTFT Reference Max" 指标：Output Tokens / Input Tokens / Latency / TTFT / TPOT / Cache Hit Rate 维度：Replay（回放）/ Reference（CLS 原始）/ Diff（差值） 统计量：Count / Mean / Min / Max / AbsMean（仅 Diff）/ P10 / P50 / P75 / P90 / P95 / P99
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMetrics(array $Metrics) 设置扁平化的对比指标，Name 编码「<指标> <维度> <统计量>」，例如： "Output Tokens Diff P90"、"Latency Replay Mean"、"TTFT Reference Max" 指标：Output Tokens / Input Tokens / Latency / TTFT / TPOT / Cache Hit Rate 维度：Replay（回放）/ Reference（CLS 原始）/ Diff（差值） 统计量：Count / Mean / Min / Max / AbsMean（仅 Diff）/ P10 / P50 / P75 / P90 / P95 / P99
注意：此字段可能返回 null，表示取不到有效值。
 */
class ReplayComparison extends AbstractModel
{
    /**
     * @var array 扁平化的对比指标，Name 编码「<指标> <维度> <统计量>」，例如： "Output Tokens Diff P90"、"Latency Replay Mean"、"TTFT Reference Max" 指标：Output Tokens / Input Tokens / Latency / TTFT / TPOT / Cache Hit Rate 维度：Replay（回放）/ Reference（CLS 原始）/ Diff（差值） 统计量：Count / Mean / Min / Max / AbsMean（仅 Diff）/ P10 / P50 / P75 / P90 / P95 / P99
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Metrics;

    /**
     * @param array $Metrics 扁平化的对比指标，Name 编码「<指标> <维度> <统计量>」，例如： "Output Tokens Diff P90"、"Latency Replay Mean"、"TTFT Reference Max" 指标：Output Tokens / Input Tokens / Latency / TTFT / TPOT / Cache Hit Rate 维度：Replay（回放）/ Reference（CLS 原始）/ Diff（差值） 统计量：Count / Mean / Min / Max / AbsMean（仅 Diff）/ P10 / P50 / P75 / P90 / P95 / P99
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
