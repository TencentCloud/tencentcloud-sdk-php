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
namespace TencentCloud\Ccc\V20200210\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 节假日设置
 *
 * @method string getCountry() 获取<p>节假日国家，支持下面18个国家和地区。此参数不支持中国大陆，中国大陆节假日直接使用（AvailableWorkTimeConfig参数）。</p><p>枚举值：</p><ul><li>VN： 越南</li><li>SG： 新加坡</li><li>NG： 尼日利亚</li><li>HK： 中国香港</li><li>KR： 韩国</li><li>PT： 葡萄牙</li><li>TH： 泰国</li><li>ID： 印尼</li><li>SA： 沙特阿拉伯</li><li>MO： 中国澳门</li><li>MX： 墨西哥</li><li>ES： 西班牙</li><li>MY： 马来西亚</li><li>PH： 菲律宾</li><li>EG： 埃及</li><li>JP： 日本</li><li>BR： 巴西</li></ul>
 * @method void setCountry(string $Country) 设置<p>节假日国家，支持下面18个国家和地区。此参数不支持中国大陆，中国大陆节假日直接使用（AvailableWorkTimeConfig参数）。</p><p>枚举值：</p><ul><li>VN： 越南</li><li>SG： 新加坡</li><li>NG： 尼日利亚</li><li>HK： 中国香港</li><li>KR： 韩国</li><li>PT： 葡萄牙</li><li>TH： 泰国</li><li>ID： 印尼</li><li>SA： 沙特阿拉伯</li><li>MO： 中国澳门</li><li>MX： 墨西哥</li><li>ES： 西班牙</li><li>MY： 马来西亚</li><li>PH： 菲律宾</li><li>EG： 埃及</li><li>JP： 日本</li><li>BR： 巴西</li></ul>
 * @method string getPolicy() 获取<p>节假日策略</p><p>枚举值：</p><ul><li>asIs： 不区分节假日，节假日按普通工作时段判断（默认）</li><li>skip： 节假日整天不工作 / 不外呼</li><li>custom： 自定义节假日外呼时段，改用HolidayTimeRanges这套独立时段</li></ul>
 * @method void setPolicy(string $Policy) 设置<p>节假日策略</p><p>枚举值：</p><ul><li>asIs： 不区分节假日，节假日按普通工作时段判断（默认）</li><li>skip： 节假日整天不工作 / 不外呼</li><li>custom： 自定义节假日外呼时段，改用HolidayTimeRanges这套独立时段</li></ul>
 * @method array getHolidayTimeRanges() 获取<p>节假日专用时段，仅 policy=custom 生效，最多 10 段</p>
 * @method void setHolidayTimeRanges(array $HolidayTimeRanges) 设置<p>节假日专用时段，仅 policy=custom 生效，最多 10 段</p>
 * @method boolean getCustomHolidayEnabled() 获取<p>是否启用自定义节假日</p>
 * @method void setCustomHolidayEnabled(boolean $CustomHolidayEnabled) 设置<p>是否启用自定义节假日</p>
 * @method array getCustomHolidays() 获取<p>自定义节假日日期区间（含首尾），格式 2006-01-02，最多 50 段</p>
 * @method void setCustomHolidays(array $CustomHolidays) 设置<p>自定义节假日日期区间（含首尾），格式 2006-01-02，最多 50 段</p>
 */
class HolidaySetting extends AbstractModel
{
    /**
     * @var string <p>节假日国家，支持下面18个国家和地区。此参数不支持中国大陆，中国大陆节假日直接使用（AvailableWorkTimeConfig参数）。</p><p>枚举值：</p><ul><li>VN： 越南</li><li>SG： 新加坡</li><li>NG： 尼日利亚</li><li>HK： 中国香港</li><li>KR： 韩国</li><li>PT： 葡萄牙</li><li>TH： 泰国</li><li>ID： 印尼</li><li>SA： 沙特阿拉伯</li><li>MO： 中国澳门</li><li>MX： 墨西哥</li><li>ES： 西班牙</li><li>MY： 马来西亚</li><li>PH： 菲律宾</li><li>EG： 埃及</li><li>JP： 日本</li><li>BR： 巴西</li></ul>
     */
    public $Country;

    /**
     * @var string <p>节假日策略</p><p>枚举值：</p><ul><li>asIs： 不区分节假日，节假日按普通工作时段判断（默认）</li><li>skip： 节假日整天不工作 / 不外呼</li><li>custom： 自定义节假日外呼时段，改用HolidayTimeRanges这套独立时段</li></ul>
     */
    public $Policy;

    /**
     * @var array <p>节假日专用时段，仅 policy=custom 生效，最多 10 段</p>
     */
    public $HolidayTimeRanges;

    /**
     * @var boolean <p>是否启用自定义节假日</p>
     */
    public $CustomHolidayEnabled;

    /**
     * @var array <p>自定义节假日日期区间（含首尾），格式 2006-01-02，最多 50 段</p>
     */
    public $CustomHolidays;

    /**
     * @param string $Country <p>节假日国家，支持下面18个国家和地区。此参数不支持中国大陆，中国大陆节假日直接使用（AvailableWorkTimeConfig参数）。</p><p>枚举值：</p><ul><li>VN： 越南</li><li>SG： 新加坡</li><li>NG： 尼日利亚</li><li>HK： 中国香港</li><li>KR： 韩国</li><li>PT： 葡萄牙</li><li>TH： 泰国</li><li>ID： 印尼</li><li>SA： 沙特阿拉伯</li><li>MO： 中国澳门</li><li>MX： 墨西哥</li><li>ES： 西班牙</li><li>MY： 马来西亚</li><li>PH： 菲律宾</li><li>EG： 埃及</li><li>JP： 日本</li><li>BR： 巴西</li></ul>
     * @param string $Policy <p>节假日策略</p><p>枚举值：</p><ul><li>asIs： 不区分节假日，节假日按普通工作时段判断（默认）</li><li>skip： 节假日整天不工作 / 不外呼</li><li>custom： 自定义节假日外呼时段，改用HolidayTimeRanges这套独立时段</li></ul>
     * @param array $HolidayTimeRanges <p>节假日专用时段，仅 policy=custom 生效，最多 10 段</p>
     * @param boolean $CustomHolidayEnabled <p>是否启用自定义节假日</p>
     * @param array $CustomHolidays <p>自定义节假日日期区间（含首尾），格式 2006-01-02，最多 50 段</p>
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
        if (array_key_exists("Country",$param) and $param["Country"] !== null) {
            $this->Country = $param["Country"];
        }

        if (array_key_exists("Policy",$param) and $param["Policy"] !== null) {
            $this->Policy = $param["Policy"];
        }

        if (array_key_exists("HolidayTimeRanges",$param) and $param["HolidayTimeRanges"] !== null) {
            $this->HolidayTimeRanges = [];
            foreach ($param["HolidayTimeRanges"] as $key => $value){
                $obj = new TimeRange();
                $obj->deserialize($value);
                array_push($this->HolidayTimeRanges, $obj);
            }
        }

        if (array_key_exists("CustomHolidayEnabled",$param) and $param["CustomHolidayEnabled"] !== null) {
            $this->CustomHolidayEnabled = $param["CustomHolidayEnabled"];
        }

        if (array_key_exists("CustomHolidays",$param) and $param["CustomHolidays"] !== null) {
            $this->CustomHolidays = [];
            foreach ($param["CustomHolidays"] as $key => $value){
                $obj = new DateRange();
                $obj->deserialize($value);
                array_push($this->CustomHolidays, $obj);
            }
        }
    }
}
