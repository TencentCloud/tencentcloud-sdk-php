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
 * 批量查询标签名称和值响应
 *
 * @method string getMessage() 获取响应消息
 * @method void setMessage(string $Message) 设置响应消息
 * @method array getItems() 获取标签信息结果列表，与请求 QueryItems 保持顺序对应
 * @method void setItems(array $Items) 设置标签信息结果列表，与请求 QueryItems 保持顺序对应
 */
class GetTagsRsp extends AbstractModel
{
    /**
     * @var string 响应消息
     */
    public $Message;

    /**
     * @var array 标签信息结果列表，与请求 QueryItems 保持顺序对应
     */
    public $Items;

    /**
     * @param string $Message 响应消息
     * @param array $Items 标签信息结果列表，与请求 QueryItems 保持顺序对应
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

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new TagInfoResult();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }
    }
}
