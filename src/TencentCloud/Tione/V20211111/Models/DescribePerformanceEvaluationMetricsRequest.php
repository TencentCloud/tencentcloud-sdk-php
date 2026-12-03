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
 * DescribePerformanceEvaluationMetrics请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method string getTaskId() 获取<p>任务ID</p>
 * @method void setTaskId(string $TaskId) 设置<p>任务ID</p>
 * @method boolean getSkipTimeSeriesMetrics() 获取为 true 时跳过时序数据，响应不返回 TimeSeriesMetrics
 * @method void setSkipTimeSeriesMetrics(boolean $SkipTimeSeriesMetrics) 设置为 true 时跳过时序数据，响应不返回 TimeSeriesMetrics
 * @method boolean getFilterObservedMetrics() 获取为 true 时结合各配置的 ObservedMetrics 过滤，只返回被观察的指标； 某配置 ObservedMetrics 为空时该配置不过滤（返回全量）
 * @method void setFilterObservedMetrics(boolean $FilterObservedMetrics) 设置为 true 时结合各配置的 ObservedMetrics 过滤，只返回被观察的指标； 某配置 ObservedMetrics 为空时该配置不过滤（返回全量）
 */
class DescribePerformanceEvaluationMetricsRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var string <p>任务ID</p>
     */
    public $TaskId;

    /**
     * @var boolean 为 true 时跳过时序数据，响应不返回 TimeSeriesMetrics
     */
    public $SkipTimeSeriesMetrics;

    /**
     * @var boolean 为 true 时结合各配置的 ObservedMetrics 过滤，只返回被观察的指标； 某配置 ObservedMetrics 为空时该配置不过滤（返回全量）
     */
    public $FilterObservedMetrics;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param string $TaskId <p>任务ID</p>
     * @param boolean $SkipTimeSeriesMetrics 为 true 时跳过时序数据，响应不返回 TimeSeriesMetrics
     * @param boolean $FilterObservedMetrics 为 true 时结合各配置的 ObservedMetrics 过滤，只返回被观察的指标； 某配置 ObservedMetrics 为空时该配置不过滤（返回全量）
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
        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
        }

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("SkipTimeSeriesMetrics",$param) and $param["SkipTimeSeriesMetrics"] !== null) {
            $this->SkipTimeSeriesMetrics = $param["SkipTimeSeriesMetrics"];
        }

        if (array_key_exists("FilterObservedMetrics",$param) and $param["FilterObservedMetrics"] !== null) {
            $this->FilterObservedMetrics = $param["FilterObservedMetrics"];
        }
    }
}
