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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 异步任务错误信息
 *
 * @method string getCode() 获取<p>任务失败的错误码。FailedOperation.ResizeRolledBack 表示变配失败，实例已回退至原规格。</p>
 * @method void setCode(string $Code) 设置<p>任务失败的错误码。FailedOperation.ResizeRolledBack 表示变配失败，实例已回退至原规格。</p>
 * @method string getMessage() 获取<p>任务失败的原因，可结合错误码判断是否需要检查实例状态后再重试。</p>
 * @method void setMessage(string $Message) 设置<p>任务失败的原因，可结合错误码判断是否需要检查实例状态后再重试。</p>
 */
class AsyncTaskError extends AbstractModel
{
    /**
     * @var string <p>任务失败的错误码。FailedOperation.ResizeRolledBack 表示变配失败，实例已回退至原规格。</p>
     */
    public $Code;

    /**
     * @var string <p>任务失败的原因，可结合错误码判断是否需要检查实例状态后再重试。</p>
     */
    public $Message;

    /**
     * @param string $Code <p>任务失败的错误码。FailedOperation.ResizeRolledBack 表示变配失败，实例已回退至原规格。</p>
     * @param string $Message <p>任务失败的原因，可结合错误码判断是否需要检查实例状态后再重试。</p>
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
        if (array_key_exists("Code",$param) and $param["Code"] !== null) {
            $this->Code = $param["Code"];
        }

        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }
    }
}
