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
 * 停止作业的描述信息
 *
 * @method string getJobId() 获取<p>作业Id</p>
 * @method void setJobId(string $JobId) 设置<p>作业Id</p>
 * @method integer getStopType() 获取<p>停止类型，1 停止 2 暂停</p>
 * @method void setStopType(integer $StopType) 设置<p>停止类型，1 停止 2 暂停</p>
 * @method string getJobInstanceSerialId() 获取<p>实例id</p>
 * @method void setJobInstanceSerialId(string $JobInstanceSerialId) 设置<p>实例id</p>
 */
class StopJobDescription extends AbstractModel
{
    /**
     * @var string <p>作业Id</p>
     */
    public $JobId;

    /**
     * @var integer <p>停止类型，1 停止 2 暂停</p>
     */
    public $StopType;

    /**
     * @var string <p>实例id</p>
     */
    public $JobInstanceSerialId;

    /**
     * @param string $JobId <p>作业Id</p>
     * @param integer $StopType <p>停止类型，1 停止 2 暂停</p>
     * @param string $JobInstanceSerialId <p>实例id</p>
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

        if (array_key_exists("StopType",$param) and $param["StopType"] !== null) {
            $this->StopType = $param["StopType"];
        }

        if (array_key_exists("JobInstanceSerialId",$param) and $param["JobInstanceSerialId"] !== null) {
            $this->JobInstanceSerialId = $param["JobInstanceSerialId"];
        }
    }
}
