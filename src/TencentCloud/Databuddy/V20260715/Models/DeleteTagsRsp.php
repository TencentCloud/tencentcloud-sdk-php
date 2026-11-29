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
 * 删除标签响应
 *
 * @method string getMessage() 获取响应消息
 * @method void setMessage(string $Message) 设置响应消息
 * @method array getTagIds() 获取物理删除成功的标签ID列表（治理标签转换为自定义标签，不在此列表中）
 * @method void setTagIds(array $TagIds) 设置物理删除成功的标签ID列表（治理标签转换为自定义标签，不在此列表中）
 */
class DeleteTagsRsp extends AbstractModel
{
    /**
     * @var string 响应消息
     */
    public $Message;

    /**
     * @var array 物理删除成功的标签ID列表（治理标签转换为自定义标签，不在此列表中）
     */
    public $TagIds;

    /**
     * @param string $Message 响应消息
     * @param array $TagIds 物理删除成功的标签ID列表（治理标签转换为自定义标签，不在此列表中）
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
        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }

        if (array_key_exists("TagIds",$param) and $param["TagIds"] !== null) {
            $this->TagIds = $param["TagIds"];
        }
    }
}
