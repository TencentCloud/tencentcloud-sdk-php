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
namespace TencentCloud\Oceanus\V20190422\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 本次启动的每个作业及其新建实例的编号
 *
 * @method string getJobId() 获取<p>作业id</p>
 * @method void setJobId(string $JobId) 设置<p>作业id</p>
 * @method integer getRunningOrderId() 获取<p>作业启动的实例序号</p>
 * @method void setRunningOrderId(integer $RunningOrderId) 设置<p>作业启动的实例序号</p>
 */
class JobRunningOrder extends AbstractModel
{
    /**
     * @var string <p>作业id</p>
     */
    public $JobId;

    /**
     * @var integer <p>作业启动的实例序号</p>
     */
    public $RunningOrderId;

    /**
     * @param string $JobId <p>作业id</p>
     * @param integer $RunningOrderId <p>作业启动的实例序号</p>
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
        if (array_key_exists("JobId",$param) and $param["JobId"] !== null) {
            $this->JobId = $param["JobId"];
        }

        if (array_key_exists("RunningOrderId",$param) and $param["RunningOrderId"] !== null) {
            $this->RunningOrderId = $param["RunningOrderId"];
        }
    }
}
