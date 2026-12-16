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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateLogStore请求参数结构体
 *
 * @method string getZoneId() 获取<p>日志库所属站点 ID 。</p>
 * @method void setZoneId(string $ZoneId) 设置<p>日志库所属站点 ID 。</p>
 * @method string getLogType() 获取<p>日志类型。取值有：</p><ul><li>l7-access-logs ：七层访问日志；</li><li>web-attack ：托管规则日志。</li></ul><p></p>
 * @method void setLogType(string $LogType) 设置<p>日志类型。取值有：</p><ul><li>l7-access-logs ：七层访问日志；</li><li>web-attack ：托管规则日志。</li></ul><p></p>
 * @method string getArea() 获取<p>数据区域。取值有：</p><ul><li>mainland ：中国大陆；</li><li>overseas ：全球（不含中国大陆）。</li></ul><p></p>
 * @method void setArea(string $Area) 设置<p>数据区域。取值有：</p><ul><li>mainland ：中国大陆；</li><li>overseas ：全球（不含中国大陆）。</li></ul><p></p>
 * @method integer getRetentionDays() 获取<p>日志库内日志留存时长，单位：天。可选值：</p><ul><li>31 ；</li><li>183 ；</li><li>365 。</li></ul><p></p>
 * @method void setRetentionDays(integer $RetentionDays) 设置<p>日志库内日志留存时长，单位：天。可选值：</p><ul><li>31 ；</li><li>183 ；</li><li>365 。</li></ul><p></p>
 */
class CreateLogStoreRequest extends AbstractModel
{
    /**
     * @var string <p>日志库所属站点 ID 。</p>
     */
    public $ZoneId;

    /**
     * @var string <p>日志类型。取值有：</p><ul><li>l7-access-logs ：七层访问日志；</li><li>web-attack ：托管规则日志。</li></ul><p></p>
     */
    public $LogType;

    /**
     * @var string <p>数据区域。取值有：</p><ul><li>mainland ：中国大陆；</li><li>overseas ：全球（不含中国大陆）。</li></ul><p></p>
     */
    public $Area;

    /**
     * @var integer <p>日志库内日志留存时长，单位：天。可选值：</p><ul><li>31 ；</li><li>183 ；</li><li>365 。</li></ul><p></p>
     */
    public $RetentionDays;

    /**
     * @param string $ZoneId <p>日志库所属站点 ID 。</p>
     * @param string $LogType <p>日志类型。取值有：</p><ul><li>l7-access-logs ：七层访问日志；</li><li>web-attack ：托管规则日志。</li></ul><p></p>
     * @param string $Area <p>数据区域。取值有：</p><ul><li>mainland ：中国大陆；</li><li>overseas ：全球（不含中国大陆）。</li></ul><p></p>
     * @param integer $RetentionDays <p>日志库内日志留存时长，单位：天。可选值：</p><ul><li>31 ；</li><li>183 ；</li><li>365 。</li></ul><p></p>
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

        if (array_key_exists("LogType",$param) and $param["LogType"] !== null) {
            $this->LogType = $param["LogType"];
        }

        if (array_key_exists("Area",$param) and $param["Area"] !== null) {
            $this->Area = $param["Area"];
        }

        if (array_key_exists("RetentionDays",$param) and $param["RetentionDays"] !== null) {
            $this->RetentionDays = $param["RetentionDays"];
        }
    }
}
