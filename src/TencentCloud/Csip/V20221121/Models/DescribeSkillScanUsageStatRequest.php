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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeSkillScanUsageStat请求参数结构体
 *
 * @method string getStartTime() 获取开始时间，统计上传时间不早于该时刻的任务
参数格式：YYYY-MM-DD HH:mm:ss
最大长度：128 字符
建议与 EndTime 同时传入；未传入时默认统计本月数据
 * @method void setStartTime(string $StartTime) 设置开始时间，统计上传时间不早于该时刻的任务
参数格式：YYYY-MM-DD HH:mm:ss
最大长度：128 字符
建议与 EndTime 同时传入；未传入时默认统计本月数据
 * @method string getEndTime() 获取结束时间，统计上传时间不晚于该时刻的任务
参数格式：YYYY-MM-DD HH:mm:ss
最大长度：128 字符
建议与 StartTime 同时传入；未传入时默认统计本月数据
 * @method void setEndTime(string $EndTime) 设置结束时间，统计上传时间不晚于该时刻的任务
参数格式：YYYY-MM-DD HH:mm:ss
最大长度：128 字符
建议与 StartTime 同时传入；未传入时默认统计本月数据
 */
class DescribeSkillScanUsageStatRequest extends AbstractModel
{
    /**
     * @var string 开始时间，统计上传时间不早于该时刻的任务
参数格式：YYYY-MM-DD HH:mm:ss
最大长度：128 字符
建议与 EndTime 同时传入；未传入时默认统计本月数据
     */
    public $StartTime;

    /**
     * @var string 结束时间，统计上传时间不晚于该时刻的任务
参数格式：YYYY-MM-DD HH:mm:ss
最大长度：128 字符
建议与 StartTime 同时传入；未传入时默认统计本月数据
     */
    public $EndTime;

    /**
     * @param string $StartTime 开始时间，统计上传时间不早于该时刻的任务
参数格式：YYYY-MM-DD HH:mm:ss
最大长度：128 字符
建议与 EndTime 同时传入；未传入时默认统计本月数据
     * @param string $EndTime 结束时间，统计上传时间不晚于该时刻的任务
参数格式：YYYY-MM-DD HH:mm:ss
最大长度：128 字符
建议与 StartTime 同时传入；未传入时默认统计本月数据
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
    }
}
