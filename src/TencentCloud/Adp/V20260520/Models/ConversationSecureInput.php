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
namespace TencentCloud\Adp\V20260520\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 安全输入组件
 *
 * @method string getTitle() 获取<p>安全输入组件标题</p>
 * @method void setTitle(string $Title) 设置<p>安全输入组件标题</p>
 * @method array getItemList() 获取<p>安全输入项</p>
 * @method void setItemList(array $ItemList) 设置<p>安全输入项</p>
 */
class ConversationSecureInput extends AbstractModel
{
    /**
     * @var string <p>安全输入组件标题</p>
     */
    public $Title;

    /**
     * @var array <p>安全输入项</p>
     */
    public $ItemList;

    /**
     * @param string $Title <p>安全输入组件标题</p>
     * @param array $ItemList <p>安全输入项</p>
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
        if (array_key_exists("Title",$param) and $param["Title"] !== null) {
            $this->Title = $param["Title"];
        }

        if (array_key_exists("ItemList",$param) and $param["ItemList"] !== null) {
            $this->ItemList = [];
            foreach ($param["ItemList"] as $key => $value){
                $obj = new ConversationSecureInputItem();
                $obj->deserialize($value);
                array_push($this->ItemList, $obj);
            }
        }
    }
}
