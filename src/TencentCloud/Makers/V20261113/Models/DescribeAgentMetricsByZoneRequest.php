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
 * DescribeAgentMetricsByZone请求参数结构体
 *
 * @method string getZoneId() 获取<p>Makers 站点 ID</p>
 * @method void setZoneId(string $ZoneId) 设置<p>Makers 站点 ID</p>
 * @method integer getStartTime() 获取<p>开始时间，Unix 秒（与 EndTime 配合；不传时按 TimeRange 生效）</p>
 * @method void setStartTime(integer $StartTime) 设置<p>开始时间，Unix 秒（与 EndTime 配合；不传时按 TimeRange 生效）</p>
 * @method integer getEndTime() 获取<p>结束时间，Unix 秒</p>
 * @method void setEndTime(integer $EndTime) 设置<p>结束时间，Unix 秒</p>
 * @method string getTimeRange() 获取<p>快捷时间范围：15min、30min、1hour、6hour、24hour、3day、7day、14day、30day，默认 24hour</p>
 * @method void setTimeRange(string $TimeRange) 设置<p>快捷时间范围：15min、30min、1hour、6hour、24hour、3day、7day、14day、30day，默认 24hour</p>
 * @method string getEnvironment() 获取<p>环境过滤：all、production、preview，默认 all</p>
 * @method void setEnvironment(string $Environment) 设置<p>环境过滤：all、production、preview，默认 all</p>
 * @method integer getOffset() 获取<p>页号（从 0 起，跳过条数 = Offset × Limit），仅作用于 Projects 明细</p>
 * @method void setOffset(integer $Offset) 设置<p>页号（从 0 起，跳过条数 = Offset × Limit），仅作用于 Projects 明细</p>
 * @method integer getLimit() 获取<p>每页项目数上限（1~100，默认 10），仅作用于 Projects 明细</p>
 * @method void setLimit(integer $Limit) 设置<p>每页项目数上限（1~100，默认 10），仅作用于 Projects 明细</p>
 */
class DescribeAgentMetricsByZoneRequest extends AbstractModel
{
    /**
     * @var string <p>Makers 站点 ID</p>
     */
    public $ZoneId;

    /**
     * @var integer <p>开始时间，Unix 秒（与 EndTime 配合；不传时按 TimeRange 生效）</p>
     */
    public $StartTime;

    /**
     * @var integer <p>结束时间，Unix 秒</p>
     */
    public $EndTime;

    /**
     * @var string <p>快捷时间范围：15min、30min、1hour、6hour、24hour、3day、7day、14day、30day，默认 24hour</p>
     */
    public $TimeRange;

    /**
     * @var string <p>环境过滤：all、production、preview，默认 all</p>
     */
    public $Environment;

    /**
     * @var integer <p>页号（从 0 起，跳过条数 = Offset × Limit），仅作用于 Projects 明细</p>
     */
    public $Offset;

    /**
     * @var integer <p>每页项目数上限（1~100，默认 10），仅作用于 Projects 明细</p>
     */
    public $Limit;

    /**
     * @param string $ZoneId <p>Makers 站点 ID</p>
     * @param integer $StartTime <p>开始时间，Unix 秒（与 EndTime 配合；不传时按 TimeRange 生效）</p>
     * @param integer $EndTime <p>结束时间，Unix 秒</p>
     * @param string $TimeRange <p>快捷时间范围：15min、30min、1hour、6hour、24hour、3day、7day、14day、30day，默认 24hour</p>
     * @param string $Environment <p>环境过滤：all、production、preview，默认 all</p>
     * @param integer $Offset <p>页号（从 0 起，跳过条数 = Offset × Limit），仅作用于 Projects 明细</p>
     * @param integer $Limit <p>每页项目数上限（1~100，默认 10），仅作用于 Projects 明细</p>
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

        if (array_key_exists("TimeRange",$param) and $param["TimeRange"] !== null) {
            $this->TimeRange = $param["TimeRange"];
        }

        if (array_key_exists("Environment",$param) and $param["Environment"] !== null) {
            $this->Environment = $param["Environment"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
