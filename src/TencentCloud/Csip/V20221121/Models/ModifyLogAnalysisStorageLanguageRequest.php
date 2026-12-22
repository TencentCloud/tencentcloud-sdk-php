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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyLogAnalysisStorageLanguage请求参数结构体
 *
 * @method array getMemberId() 获取集团账号的成员id
 * @method void setMemberId(array $MemberId) 设置集团账号的成员id
 * @method array getStorageLanguageList() 获取<p>需要修改的产品日志存储语言配置列表</p>
 * @method void setStorageLanguageList(array $StorageLanguageList) 设置<p>需要修改的产品日志存储语言配置列表</p>
 */
class ModifyLogAnalysisStorageLanguageRequest extends AbstractModel
{
    /**
     * @var array 集团账号的成员id
     */
    public $MemberId;

    /**
     * @var array <p>需要修改的产品日志存储语言配置列表</p>
     */
    public $StorageLanguageList;

    /**
     * @param array $MemberId 集团账号的成员id
     * @param array $StorageLanguageList <p>需要修改的产品日志存储语言配置列表</p>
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
        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("StorageLanguageList",$param) and $param["StorageLanguageList"] !== null) {
            $this->StorageLanguageList = [];
            foreach ($param["StorageLanguageList"] as $key => $value){
                $obj = new LogAnalysisStorageLanguageEntry();
                $obj->deserialize($value);
                array_push($this->StorageLanguageList, $obj);
            }
        }
    }
}
