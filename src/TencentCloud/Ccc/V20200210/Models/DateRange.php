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
 * 日期范围，格式为 2027-04-13
 *
 * @method string getStartDate() 获取<p>开始日期（包含）</p>
 * @method void setStartDate(string $StartDate) 设置<p>开始日期（包含）</p>
 * @method string getEndDate() 获取<p>结束日期（包含）</p>
 * @method void setEndDate(string $EndDate) 设置<p>结束日期（包含）</p>
 */
class DateRange extends AbstractModel
{
    /**
     * @var string <p>开始日期（包含）</p>
     */
    public $StartDate;

    /**
     * @var string <p>结束日期（包含）</p>
     */
    public $EndDate;

    /**
     * @param string $StartDate <p>开始日期（包含）</p>
     * @param string $EndDate <p>结束日期（包含）</p>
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
        if (array_key_exists("StartDate",$param) and $param["StartDate"] !== null) {
            $this->StartDate = $param["StartDate"];
        }

        if (array_key_exists("EndDate",$param) and $param["EndDate"] !== null) {
            $this->EndDate = $param["EndDate"];
        }
    }
}
