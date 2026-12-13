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
 * 云日志服务相关信息
 *
 * @method string getLogsetName() 获取<p>log名</p>
 * @method void setLogsetName(string $LogsetName) 设置<p>log名</p>
 * @method string getLogsetId() 获取<p>log-id</p>
 * @method void setLogsetId(string $LogsetId) 设置<p>log-id</p>
 * @method string getTopicName() 获取<p>topic名</p>
 * @method void setTopicName(string $TopicName) 设置<p>topic名</p>
 * @method string getTopicId() 获取<p>topic-id</p>
 * @method void setTopicId(string $TopicId) 设置<p>topic-id</p>
 * @method string getRegion() 获取<p>cls日志所属地域</p>
 * @method void setRegion(string $Region) 设置<p>cls日志所属地域</p>
 * @method integer getPeriod() 获取<p>topic保存时长 默认7天</p>
 * @method void setPeriod(integer $Period) 设置<p>topic保存时长 默认7天</p>
 */
class LogServiceInfo extends AbstractModel
{
    /**
     * @var string <p>log名</p>
     */
    public $LogsetName;

    /**
     * @var string <p>log-id</p>
     */
    public $LogsetId;

    /**
     * @var string <p>topic名</p>
     */
    public $TopicName;

    /**
     * @var string <p>topic-id</p>
     */
    public $TopicId;

    /**
     * @var string <p>cls日志所属地域</p>
     */
    public $Region;

    /**
     * @var integer <p>topic保存时长 默认7天</p>
     */
    public $Period;

    /**
     * @param string $LogsetName <p>log名</p>
     * @param string $LogsetId <p>log-id</p>
     * @param string $TopicName <p>topic名</p>
     * @param string $TopicId <p>topic-id</p>
     * @param string $Region <p>cls日志所属地域</p>
     * @param integer $Period <p>topic保存时长 默认7天</p>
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
        if (array_key_exists("LogsetName",$param) and $param["LogsetName"] !== null) {
            $this->LogsetName = $param["LogsetName"];
        }

        if (array_key_exists("LogsetId",$param) and $param["LogsetId"] !== null) {
            $this->LogsetId = $param["LogsetId"];
        }

        if (array_key_exists("TopicName",$param) and $param["TopicName"] !== null) {
            $this->TopicName = $param["TopicName"];
        }

        if (array_key_exists("TopicId",$param) and $param["TopicId"] !== null) {
            $this->TopicId = $param["TopicId"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("Period",$param) and $param["Period"] !== null) {
            $this->Period = $param["Period"];
        }
    }
}
