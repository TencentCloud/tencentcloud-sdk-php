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
 * 单个资产打标结果
 *
 * @method boolean getSuccess() 获取该资产打标是否成功
 * @method void setSuccess(boolean $Success) 设置该资产打标是否成功
 * @method string getMessage() 获取失败时的错误信息，成功时为空
 * @method void setMessage(string $Message) 设置失败时的错误信息，成功时为空
 */
class AttachAssetTagResult extends AbstractModel
{
    /**
     * @var boolean 该资产打标是否成功
     */
    public $Success;

    /**
     * @var string 失败时的错误信息，成功时为空
     */
    public $Message;

    /**
     * @param boolean $Success 该资产打标是否成功
     * @param string $Message 失败时的错误信息，成功时为空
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
        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }
    }
}
