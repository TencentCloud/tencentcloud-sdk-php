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
 * DescribeTimingFunctionAnalysisData请求参数结构体
 *
 * @method string getZoneId() 获取<p>Makers 站点 ID</p>
 * @method void setZoneId(string $ZoneId) 设置<p>Makers 站点 ID</p>
 * @method string getStartTime() 获取<p>开始时间，ISO 8601 带时区</p>
 * @method void setStartTime(string $StartTime) 设置<p>开始时间，ISO 8601 带时区</p>
 * @method string getEndTime() 获取<p>结束时间，ISO 8601 带时区</p>
 * @method void setEndTime(string $EndTime) 设置<p>结束时间，ISO 8601 带时区</p>
 * @method string getInterval() 获取<p>时间粒度：min、5min、hour、day</p>
 * @method void setInterval(string $Interval) 设置<p>时间粒度：min、5min、hour、day</p>
 * @method array getMetricNames() 获取<p>指标名列表：function_requestCount、function_cpuCostTime、function_wallClockTime 及 p50/p90/p99 分位指标</p>
 * @method void setMetricNames(array $MetricNames) 设置<p>指标名列表：function_requestCount、function_cpuCostTime、function_wallClockTime 及 p50/p90/p99 分位指标</p>
 * @method array getFilters() 获取<p>过滤条件列表</p>
 * @method void setFilters(array $Filters) 设置<p>过滤条件列表</p>
 * @method string getArea() 获取<p>统计地域：global、mainland、overseas</p>
 * @method void setArea(string $Area) 设置<p>统计地域：global、mainland、overseas</p>
 * @method string getProjectId() 获取<p>项目 ID</p>
 * @method void setProjectId(string $ProjectId) 设置<p>项目 ID</p>
 * @method string getEnv() 获取<p>部署环境 slug</p>
 * @method void setEnv(string $Env) 设置<p>部署环境 slug</p>
 * @method array getHosts() 获取<p>指定域名列表</p>
 * @method void setHosts(array $Hosts) 设置<p>指定域名列表</p>
 */
class DescribeTimingFunctionAnalysisDataRequest extends AbstractModel
{
    /**
     * @var string <p>Makers 站点 ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>开始时间，ISO 8601 带时区</p>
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
     * @var array <p>指标名列表：function_requestCount、function_cpuCostTime、function_wallClockTime 及 p50/p90/p99 分位指标</p>
     */
    public $MetricNames;

    /**
     * @var array <p>过滤条件列表</p>
     */
    public $Filters;

    /**
     * @var string <p>统计地域：global、mainland、overseas</p>
     */
    public $Area;

    /**
     * @var string <p>项目 ID</p>
     */
    public $ProjectId;

    /**
     * @var string <p>部署环境 slug</p>
     */
    public $Env;

    /**
     * @var array <p>指定域名列表</p>
     */
    public $Hosts;

    /**
     * @param string $ZoneId <p>Makers 站点 ID</p>
     * @param string $StartTime <p>开始时间，ISO 8601 带时区</p>
     * @param string $EndTime <p>结束时间，ISO 8601 带时区</p>
     * @param string $Interval <p>时间粒度：min、5min、hour、day</p>
     * @param array $MetricNames <p>指标名列表：function_requestCount、function_cpuCostTime、function_wallClockTime 及 p50/p90/p99 分位指标</p>
     * @param array $Filters <p>过滤条件列表</p>
     * @param string $Area <p>统计地域：global、mainland、overseas</p>
     * @param string $ProjectId <p>项目 ID</p>
     * @param string $Env <p>部署环境 slug</p>
     * @param array $Hosts <p>指定域名列表</p>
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

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new AnalysisFilter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Area",$param) and $param["Area"] !== null) {
            $this->Area = $param["Area"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("Env",$param) and $param["Env"] !== null) {
            $this->Env = $param["Env"];
        }

        if (array_key_exists("Hosts",$param) and $param["Hosts"] !== null) {
            $this->Hosts = $param["Hosts"];
        }
    }
}
