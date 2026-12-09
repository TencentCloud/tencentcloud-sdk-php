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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeZoneL7AnalysisData请求参数结构体
 *
 * @method string getZoneId() 获取<p>Makers 站点 ID</p>
 * @method void setZoneId(string $ZoneId) 设置<p>Makers 站点 ID</p>
 * @method string getStartTime() 获取<p>开始时间，ISO 8601 带时区，如 2026-12-08T15:00:00+08:00；跨度上限 32 天</p>
 * @method void setStartTime(string $StartTime) 设置<p>开始时间，ISO 8601 带时区，如 2026-12-08T15:00:00+08:00；跨度上限 32 天</p>
 * @method string getEndTime() 获取<p>结束时间，ISO 8601 带时区</p>
 * @method void setEndTime(string $EndTime) 设置<p>结束时间，ISO 8601 带时区</p>
 * @method string getInterval() 获取<p>时间粒度：min、5min、hour、day</p>
 * @method void setInterval(string $Interval) 设置<p>时间粒度：min、5min、hour、day</p>
 * @method array getMetricNames() 获取<p>指标名列表，如 l7Flow_flux、l7Flow_request、l7Flow_bandwidth</p>
 * @method void setMetricNames(array $MetricNames) 设置<p>指标名列表，如 l7Flow_flux、l7Flow_request、l7Flow_bandwidth</p>
 */
class DescribeZoneL7AnalysisDataRequest extends AbstractModel
{
    /**
     * @var string <p>Makers 站点 ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>开始时间，ISO 8601 带时区，如 2026-12-08T15:00:00+08:00；跨度上限 32 天</p>
     */
    public $StartTime;

    /**
     * @var string <p>结束时间，ISO 8601 带时区</p>
     */
    public $EndTime;

    /**
     * @var string <p>时间粒度：min、5min、hour、day</p>
     */
    public $Interval;

    /**
     * @var array <p>指标名列表，如 l7Flow_flux、l7Flow_request、l7Flow_bandwidth</p>
     */
    public $MetricNames;

    /**
     * @param string $ZoneId <p>Makers 站点 ID</p>
     * @param string $StartTime <p>开始时间，ISO 8601 带时区，如 2026-12-08T15:00:00+08:00；跨度上限 32 天</p>
     * @param string $EndTime <p>结束时间，ISO 8601 带时区</p>
     * @param string $Interval <p>时间粒度：min、5min、hour、day</p>
     * @param array $MetricNames <p>指标名列表，如 l7Flow_flux、l7Flow_request、l7Flow_bandwidth</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Interval",$param) and $param["Interval"] !== null) {
            $this->Interval = $param["Interval"];
        }

        if (array_key_exists("MetricNames",$param) and $param["MetricNames"] !== null) {
            $this->MetricNames = $param["MetricNames"];
        }
    }
}
