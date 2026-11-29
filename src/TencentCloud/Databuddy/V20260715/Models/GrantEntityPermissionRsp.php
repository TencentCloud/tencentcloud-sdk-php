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
 * 授权实体权限响应
 *
 * @method boolean getAllSuccess() 获取授权是否全部成功
 * @method void setAllSuccess(boolean $AllSuccess) 设置授权是否全部成功
 * @method array getFailedItems() 获取授权失败的项
 * @method void setFailedItems(array $FailedItems) 设置授权失败的项
 */
class GrantEntityPermissionRsp extends AbstractModel
{
    /**
     * @var boolean 授权是否全部成功
     */
    public $AllSuccess;

    /**
     * @var array 授权失败的项
     */
    public $FailedItems;

    /**
     * @param boolean $AllSuccess 授权是否全部成功
     * @param array $FailedItems 授权失败的项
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
        if (array_key_exists("AllSuccess",$param) and $param["AllSuccess"] !== null) {
            $this->AllSuccess = $param["AllSuccess"];
        }

        if (array_key_exists("FailedItems",$param) and $param["FailedItems"] !== null) {
            $this->FailedItems = [];
            foreach ($param["FailedItems"] as $key => $value){
                $obj = new PermissionFailItem();
                $obj->deserialize($value);
                array_push($this->FailedItems, $obj);
            }
        }
    }
}
