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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * EnvInfo，环境详细信息（公司内部版）
 *
 * @method string getCircleEndTime() 获取<p>当前周期结束时间</p>
 * @method void setCircleEndTime(string $CircleEndTime) 设置<p>当前周期结束时间</p>
 */
class EnvInfoInner extends AbstractModel
{
    /**
     * @var string <p>当前周期结束时间</p>
     */
    public $CircleEndTime;

    /**
     * @param string $CircleEndTime <p>当前周期结束时间</p>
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
        if (array_key_exists("CircleEndTime",$param) and $param["CircleEndTime"] !== null) {
            $this->CircleEndTime = $param["CircleEndTime"];
        }
    }
}
