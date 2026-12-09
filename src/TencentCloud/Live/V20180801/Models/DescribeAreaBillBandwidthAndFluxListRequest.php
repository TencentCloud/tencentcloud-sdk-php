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
namespace TencentCloud\Live\V20180801\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAreaBillBandwidthAndFluxList请求参数结构体
 *
 * @method string getStartTime() 获取<p>起始时间点，使用UTC格式时间，例如：2019-01-08T10:00:00+08:00。注意：北京时间值为 UTC 时间值 + 8 小时，格式按照 ISO 8601 标准表示，详见 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式说明</a>。</p><p>参数格式：2019-01-08T10:00:00+08:00</p>
 * @method void setStartTime(string $StartTime) 设置<p>起始时间点，使用UTC格式时间，例如：2019-01-08T10:00:00+08:00。注意：北京时间值为 UTC 时间值 + 8 小时，格式按照 ISO 8601 标准表示，详见 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式说明</a>。</p><p>参数格式：2019-01-08T10:00:00+08:00</p>
 * @method string getEndTime() 获取<p>结束时间点，使用UTC格式时间，例如：2019-01-08T10:00:00+08:00。注意：北京时间值为 UTC 时间值 + 8 小时，格式按照 ISO 8601 标准表示，详见 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式说明</a>。起始和结束时间跨度不支持超过1天。</p><p>参数格式：2019-01-08T10:00:00+08:00</p>
 * @method void setEndTime(string $EndTime) 设置<p>结束时间点，使用UTC格式时间，例如：2019-01-08T10:00:00+08:00。注意：北京时间值为 UTC 时间值 + 8 小时，格式按照 ISO 8601 标准表示，详见 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式说明</a>。起始和结束时间跨度不支持超过1天。</p><p>参数格式：2019-01-08T10:00:00+08:00</p>
 * @method array getPlayDomains() 获取<p>直播播放域名，若不填，表示总体数据。</p>
 * @method void setPlayDomains(array $PlayDomains) 设置<p>直播播放域名，若不填，表示总体数据。</p>
 */
class DescribeAreaBillBandwidthAndFluxListRequest extends AbstractModel
{
    /**
     * @var string <p>起始时间点，使用UTC格式时间，例如：2019-01-08T10:00:00+08:00。注意：北京时间值为 UTC 时间值 + 8 小时，格式按照 ISO 8601 标准表示，详见 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式说明</a>。</p><p>参数格式：2019-01-08T10:00:00+08:00</p>
     */
    public $StartTime;

    /**
     * @var string <p>结束时间点，使用UTC格式时间，例如：2019-01-08T10:00:00+08:00。注意：北京时间值为 UTC 时间值 + 8 小时，格式按照 ISO 8601 标准表示，详见 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式说明</a>。起始和结束时间跨度不支持超过1天。</p><p>参数格式：2019-01-08T10:00:00+08:00</p>
     */
    public $EndTime;

    /**
     * @var array <p>直播播放域名，若不填，表示总体数据。</p>
     */
    public $PlayDomains;

    /**
     * @param string $StartTime <p>起始时间点，使用UTC格式时间，例如：2019-01-08T10:00:00+08:00。注意：北京时间值为 UTC 时间值 + 8 小时，格式按照 ISO 8601 标准表示，详见 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式说明</a>。</p><p>参数格式：2019-01-08T10:00:00+08:00</p>
     * @param string $EndTime <p>结束时间点，使用UTC格式时间，例如：2019-01-08T10:00:00+08:00。注意：北京时间值为 UTC 时间值 + 8 小时，格式按照 ISO 8601 标准表示，详见 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式说明</a>。起始和结束时间跨度不支持超过1天。</p><p>参数格式：2019-01-08T10:00:00+08:00</p>
     * @param array $PlayDomains <p>直播播放域名，若不填，表示总体数据。</p>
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
        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("PlayDomains",$param) and $param["PlayDomains"] !== null) {
            $this->PlayDomains = $param["PlayDomains"];
        }
    }
}
