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
 * DescribeBlobStats请求参数结构体
 *
 * @method string getZoneId() 获取<p>Makers 站点 ID</p>
 * @method void setZoneId(string $ZoneId) 设置<p>Makers 站点 ID</p>
 * @method string getGranularity() 获取<p>聚合粒度：5min、1hour、1day</p>
 * @method void setGranularity(string $Granularity) 设置<p>聚合粒度：5min、1hour、1day</p>
 * @method string getStartTime() 获取<p>UTC 开始时间，格式 YYYY-MM-DD HH:mm:ss</p>
 * @method void setStartTime(string $StartTime) 设置<p>UTC 开始时间，格式 YYYY-MM-DD HH:mm:ss</p>
 * @method string getEndTime() 获取<p>UTC 结束时间，格式 YYYY-MM-DD HH:mm:ss</p>
 * @method void setEndTime(string $EndTime) 设置<p>UTC 结束时间，格式 YYYY-MM-DD HH:mm:ss</p>
 * @method string getProjectId() 获取<p>项目 ID，不传则按站点汇总</p>
 * @method void setProjectId(string $ProjectId) 设置<p>项目 ID，不传则按站点汇总</p>
 * @method integer getTimezoneOffset() 获取<p>时区偏移（分钟，UTC 以东为正，如 UTC+8 为 480）</p>
 * @method void setTimezoneOffset(integer $TimezoneOffset) 设置<p>时区偏移（分钟，UTC 以东为正，如 UTC+8 为 480）</p>
 */
class DescribeBlobStatsRequest extends AbstractModel
{
    /**
     * @var string <p>Makers 站点 ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>聚合粒度：5min、1hour、1day</p>
     */
    public $Granularity;

    /**
     * @var string <p>UTC 开始时间，格式 YYYY-MM-DD HH:mm:ss</p>
     */
    public $StartTime;

    /**
     * @var string <p>UTC 结束时间，格式 YYYY-MM-DD HH:mm:ss</p>
     */
    public $EndTime;

    /**
     * @var string <p>项目 ID，不传则按站点汇总</p>
     */
    public $ProjectId;

    /**
     * @var integer <p>时区偏移（分钟，UTC 以东为正，如 UTC+8 为 480）</p>
     */
    public $TimezoneOffset;

    /**
     * @param string $ZoneId <p>Makers 站点 ID</p>
     * @param string $Granularity <p>聚合粒度：5min、1hour、1day</p>
     * @param string $StartTime <p>UTC 开始时间，格式 YYYY-MM-DD HH:mm:ss</p>
     * @param string $EndTime <p>UTC 结束时间，格式 YYYY-MM-DD HH:mm:ss</p>
     * @param string $ProjectId <p>项目 ID，不传则按站点汇总</p>
     * @param integer $TimezoneOffset <p>时区偏移（分钟，UTC 以东为正，如 UTC+8 为 480）</p>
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

        if (array_key_exists("Granularity",$param) and $param["Granularity"] !== null) {
            $this->Granularity = $param["Granularity"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("TimezoneOffset",$param) and $param["TimezoneOffset"] !== null) {
            $this->TimezoneOffset = $param["TimezoneOffset"];
        }
    }
}
