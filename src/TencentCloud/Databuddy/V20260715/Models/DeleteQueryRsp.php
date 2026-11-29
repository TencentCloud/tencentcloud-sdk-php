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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 删除SQL脚本响应
 *
 * @method string getQueryId() 获取SQL脚本ID
 * @method void setQueryId(string $QueryId) 设置SQL脚本ID
 * @method boolean getStatus() 获取操作状态：true(成功) 或 false(失败)
 * @method void setStatus(boolean $Status) 设置操作状态：true(成功) 或 false(失败)
 */
class DeleteQueryRsp extends AbstractModel
{
    /**
     * @var string SQL脚本ID
     */
    public $QueryId;

    /**
     * @var boolean 操作状态：true(成功) 或 false(失败)
     */
    public $Status;

    /**
     * @param string $QueryId SQL脚本ID
     * @param boolean $Status 操作状态：true(成功) 或 false(失败)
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
        if (array_key_exists("QueryId",$param) and $param["QueryId"] !== null) {
            $this->QueryId = $param["QueryId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
